<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Assignment;
use App\Entity\Roster;
use App\Entity\User;
use App\Enum\Position;
use App\Enum\UserRole;
use App\Repository\RosterRepository;
use App\Repository\UserRepository;
use App\Service\MyShift;
use App\Service\MyShiftsService;
use App\Tests\Mail\RosterTestData;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

final class MyShiftsServiceTest extends KernelTestCase
{
    use RosterTestData;

    private EntityManagerInterface $em;
    private MyShiftsService $service;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = self::getContainer();
        $this->em = $container->get(EntityManagerInterface::class);
        $this->service = $container->get(MyShiftsService::class);
        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->em->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testASignedInEmployeeSeesTheirOwnUpcomingShifts(): void
    {
        $data = $this->createRoster(); // published, week of 2031-02-03: Anna Monday morning, Ben Monday night
        $this->signInAs($data['anna']->getUser());

        $mine = $this->service->upcoming();

        self::assertSame(['Anna'], array_unique(array_map(static fn (Assignment $a): string => $a->getEmployee()->getName(), $mine)));
        self::assertCount(1, $mine);
        self::assertSame('2031-02-03', $mine[0]->getShift()->getDate()->format('Y-m-d'));
    }

    public function testNobodyElsesShiftsAreIncluded(): void
    {
        $data = $this->createRoster();
        $this->signInAs($data['clara']->getUser()); // Clara has no shift at all

        self::assertSame([], $this->service->upcoming());
    }

    public function testShiftsThatAreAlreadyOverAreLeftOut(): void
    {
        $data = $this->createRoster();
        $past = new Roster(new \DateTimeImmutable('2020-02-03'));
        $past->publish();
        self::getContainer()->get(RosterRepository::class)->save($past);
        $this->assign($this->createShift($past, '2020-02-04', '08:00', '14:00', Position::Barista, 1), $data['anna']);
        $this->signInAs($data['anna']->getUser());

        $dates = array_map(static fn (Assignment $a): string => $a->getShift()->getDate()->format('Y'), $this->service->upcoming());

        self::assertSame(['2031'], $dates);
    }

    public function testShiftsOfADraftRosterAreLeftOut(): void
    {
        $data = $this->createRoster();
        $draft = new Roster(new \DateTimeImmutable('2031-03-03'));
        self::getContainer()->get(RosterRepository::class)->save($draft);
        $this->assign($this->createShift($draft, '2031-03-04', '08:00', '14:00', Position::Barista, 1), $data['anna']);
        $this->signInAs($data['anna']->getUser());

        self::assertCount(1, $this->service->upcoming()); // only the published Monday
    }

    public function testALoginWithoutAnEmployeeProfileSeesNothing(): void
    {
        $this->createRoster();
        $plain = new User('plain-my-shifts@example.com', 'hash', UserRole::Employee);
        self::getContainer()->get(UserRepository::class)->save($plain);
        $this->signInAs($plain);

        self::assertSame([], $this->service->upcoming());
    }

    public function testTheAssignmentCarriesWhatTheScreenNeeds(): void
    {
        $data = $this->createRoster();
        $this->signInAs($data['anna']->getUser());

        $assignment = $this->service->upcoming()[0];

        self::assertNotNull($assignment->getId());
        self::assertSame(Position::Barista, $assignment->getShift()->getRequiredPosition());
        self::assertSame('2031-02-03', $assignment->getShift()->getRoster()->getWeekStart()->format('Y-m-d'));
    }

    // ---- the hours of the week, for the weekly bar ---------------------------------

    public function testEveryShiftCarriesTheHoursOfItsWholeWeek(): void
    {
        $data = $this->createRoster(); // Anna works Monday 08:00 to 14:00 (6 h); Ben's night is not hers
        $this->assign($this->createShift($data['roster'], '2031-02-05', '10:00', '16:00', Position::Barista, 1), $data['anna']);
        $this->signInAs($data['anna']->getUser());

        $items = $this->service->upcomingWithWeekHours();

        self::assertCount(2, $items);
        self::assertSame([720, 720], array_map(static fn (MyShift $item): int => $item->weekMinutes, $items));
        self::assertSame(20, $items[0]->maxWeeklyHours());
    }

    public function testAnOvernightShiftCountsInFullInTheWeekItStarts(): void
    {
        $data = $this->createRoster();
        // Sunday 20:00 to Monday 04:00 (8 h) belongs to the week of 2031-02-03.
        $this->assign($this->createShift($data['roster'], '2031-02-09', '20:00', '04:00', Position::Barista, 1), $data['anna']);
        $this->signInAs($data['anna']->getUser());

        $items = $this->service->upcomingWithWeekHours();

        self::assertSame([840, 840], array_map(static fn (MyShift $item): int => $item->weekMinutes, $items));
    }

    public function testEachWeekHasItsOwnHours(): void
    {
        $data = $this->createRoster(); // week 1: 6 h
        $next = new Roster(new \DateTimeImmutable('2031-02-10'));
        $next->publish();
        self::getContainer()->get(RosterRepository::class)->save($next);
        $this->assign($this->createShift($next, '2031-02-11', '08:00', '12:00', Position::Barista, 1), $data['anna']);
        $this->signInAs($data['anna']->getUser());

        $items = $this->service->upcomingWithWeekHours();

        self::assertSame([360, 240], array_map(static fn (MyShift $item): int => $item->weekMinutes, $items));
    }

    public function testAShiftThatIsAlreadyOverStillCountsInTheHoursOfItsWeek(): void
    {
        $anna = $this->createEmployee('Anna');
        $monday = new \DateTimeImmutable('monday this week');
        $roster = new Roster($monday);
        $roster->publish();
        self::getContainer()->get(RosterRepository::class)->save($roster);
        // Monday 00:00 to 00:30 is over (30 min). Sunday 23:30 to Monday 06:00 is still to come (6.5 h).
        $over = $this->createShift($roster, $monday->format('Y-m-d'), '00:00', '00:30', Position::Barista, 1);
        $coming = $this->createShift($roster, $monday->modify('+6 days')->format('Y-m-d'), '23:30', '06:00', Position::Barista, 1);
        $this->assign($over, $anna);
        $this->assign($coming, $anna);
        $this->signInAs($anna->getUser());

        $items = array_filter(
            $this->service->upcomingWithWeekHours(),
            static fn (MyShift $item): bool => $item->assignment->getShift()->getId() === $coming->getId(),
        );

        self::assertCount(1, $items);
        self::assertSame(420, array_values($items)[0]->weekMinutes);
    }

    public function testALoginWithoutAnEmployeeProfileHasNoHours(): void
    {
        $this->createRoster();
        $plain = new User('plain-hours@example.com', 'hash', UserRole::Employee);
        self::getContainer()->get(UserRepository::class)->save($plain);
        $this->signInAs($plain);

        self::assertSame([], $this->service->upcomingWithWeekHours());
    }

    private function signInAs(User $user): void
    {
        self::getContainer()->get(TokenStorageInterface::class)
            ->setToken(new UsernamePasswordToken($user, 'api', $user->getRoles()));
    }
}

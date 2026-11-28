<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Roster;
use App\Entity\User;
use App\Enum\Position;
use App\Enum\UserRole;
use App\Repository\RosterRepository;
use App\Repository\UserRepository;
use App\Service\HoursRow;
use App\Service\HoursService;
use App\Tests\Mail\RosterTestData;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * February 2031 (RosterTestData): a published roster with Anna on Monday 3 Feb 08:00 to 14:00 (6 hours) and
 * Ben on Monday 3 Feb 18:00 to 02:00 (8 hours, overnight); Clara has no shift. A draft roster adds Anna on
 * Tuesday 11 Feb 09:00 to 13:00 (4 hours).
 */
final class HoursServiceTest extends KernelTestCase
{
    use RosterTestData;

    private EntityManagerInterface $em;
    private HoursService $service;
    /** @var array{roster: Roster, anna: \App\Entity\Employee, ben: \App\Entity\Employee, clara: \App\Entity\Employee} */
    private array $data;
    private User $manager;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = self::getContainer();
        $this->em = $container->get(EntityManagerInterface::class);
        $this->service = $container->get(HoursService::class);
        $this->em->getConnection()->beginTransaction();

        $this->data = $this->createRoster();
        $draft = new Roster(new \DateTimeImmutable('2031-02-10'));
        $container->get(RosterRepository::class)->save($draft);
        $this->assign($this->createShift($draft, '2031-02-11', '09:00', '13:00', Position::Barista, 1), $this->data['anna']);

        $this->manager = new User('boss-hours@example.com', 'hash', UserRole::Manager);
        $container->get(UserRepository::class)->save($this->manager);
        $this->signInAs($this->manager);
    }

    protected function tearDown(): void
    {
        $this->em->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testTheManagerSeesEveryActiveEmployeeWithPublishedAndDraftHoursSeparately(): void
    {
        $rows = $this->summary($this->service->overview('2031-02'));

        self::assertSame(
            ['Anna' => [360, 240], 'Ben' => [480, 0], 'Clara' => [0, 0]],
            $rows,
        );
    }

    public function testTheTotalIsPublishedPlusDraft(): void
    {
        $anna = $this->service->overview('2031-02')[0];

        self::assertSame('Anna', $anna->employee->getName());
        self::assertSame(600, $anna->totalMinutes());
    }

    public function testAnOvernightShiftCountsInFullInTheMonthItStarts(): void
    {
        $roster = $this->data['roster'];
        $this->assign($this->createShift($roster, '2031-01-31', '22:00', '06:00', Position::Barista, 1), $this->data['clara']);

        self::assertSame(480, $this->summary($this->service->overview('2031-01'))['Clara'][0]);
        self::assertSame(0, $this->summary($this->service->overview('2031-02'))['Clara'][0]);
    }

    public function testADeactivatedEmployeeAppearsOnlyInMonthsWhereTheyHaveHours(): void
    {
        $gone = $this->createEmployee('Gone', Position::Barista, active: false);
        $this->assign($this->createShift($this->data['roster'], '2031-03-04', '08:00', '12:00', Position::Barista, 1), $gone);

        self::assertArrayHasKey('Gone', $this->summary($this->service->overview('2031-03')));
        self::assertArrayNotHasKey('Gone', $this->summary($this->service->overview('2031-02')));
    }

    public function testAnEmployeeSeesOnlyTheirOwnPublishedHours(): void
    {
        $this->signInAs($this->data['anna']->getUser());

        $rows = $this->service->overview('2031-02');

        self::assertCount(1, $rows);
        self::assertSame('Anna', $rows[0]->employee->getName());
        self::assertSame(360, $rows[0]->publishedMinutes); // the 4 draft hours are not theirs to see yet
        self::assertNull($rows[0]->draftMinutes);
        self::assertSame(360, $rows[0]->totalMinutes());
    }

    public function testALoginWithoutAnEmployeeProfileSeesNothingUnlessTheyAreAManager(): void
    {
        $plain = new User('plain-hours@example.com', 'hash', UserRole::Employee);
        self::getContainer()->get(UserRepository::class)->save($plain);
        $this->signInAs($plain);

        self::assertSame([], $this->service->overview('2031-02'));
    }

    public function testTheMonthDefaultsToTheCurrentOne(): void
    {
        self::assertSame('2031-02', $this->service->resolveMonth('2031-02'));
        self::assertSame((new \DateTimeImmutable())->format('Y-m'), $this->service->resolveMonth(null));
    }

    /**
     * @param list<HoursRow> $rows
     *
     * @return array<string, array{int, int|null}> name => [published minutes, draft minutes]
     */
    private function summary(array $rows): array
    {
        $summary = [];
        foreach ($rows as $row) {
            $summary[$row->employee->getName()] = [$row->publishedMinutes, $row->draftMinutes];
        }

        return $summary;
    }

    private function signInAs(User $user): void
    {
        self::getContainer()->get(TokenStorageInterface::class)
            ->setToken(new UsernamePasswordToken($user, 'api', $user->getRoles()));
    }
}

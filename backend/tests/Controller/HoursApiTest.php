<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Assignment;
use App\Entity\Employee;
use App\Entity\Roster;
use App\Entity\Shift;
use App\Enum\ContractType;
use App\Enum\Position;
use App\Enum\UserRole;
use App\Repository\AssignmentRepository;
use App\Repository\EmployeeRepository;
use App\Repository\RosterRepository;
use App\Repository\ShiftRepository;
use App\Repository\UserRepository;

/**
 * February 2031: Anna (the test employee login) works Monday 3 Feb 08:00 to 14:00 in a published roster (6 hours)
 * and Tuesday 11 Feb 09:00 to 13:00 in a draft roster (4 hours); Ben works Monday 3 Feb 18:00 to 02:00 (8 hours).
 */
final class HoursApiTest extends ApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Everything is created before the first request: a request resets the entity manager.
        $container = self::getContainer();
        $annaUser = $container->get(UserRepository::class)->findOneBy(['email' => self::EMPLOYEE_EMAIL]);
        self::assertNotNull($annaUser);
        $anna = $this->saveEmployee(new Employee($annaUser, 'Anna', Position::Barista, ContractType::PartTime, 20));
        $ben = $this->saveEmployee(new Employee($this->saveUser('ben-hours@example.com', UserRole::Employee), 'Ben', Position::Service, ContractType::FullTime, 40));

        $published = $this->roster('2031-02-03', publish: true);
        $this->assign($this->shift($published, '2031-02-03', '08:00', '14:00'), $anna);
        $this->assign($this->shift($published, '2031-02-03', '18:00', '02:00'), $ben);
        $draft = $this->roster('2031-02-10', publish: false);
        $this->assign($this->shift($draft, '2031-02-11', '09:00', '13:00'), $anna);
    }

    public function testRequestsNeedALogin(): void
    {
        $this->call('GET', '/api/hours?month=2031-02');
        self::assertResponseStatusCodeSame(401);

        $this->call('GET', '/api/hours/export?month=2031-02');
        self::assertResponseStatusCodeSame(401);
    }

    public function testTheManagerGetsEveryEmployeeWithPublishedDraftAndTotalHours(): void
    {
        $this->call('GET', '/api/hours?month=2031-02', null, $this->managerToken());

        self::assertResponseStatusCodeSame(200);
        $body = $this->body();
        self::assertSame('2031-02', $body['month']);
        $byName = array_column($body['rows'], null, 'name');
        self::assertSame(['Anna', 'Ben'], array_keys($byName));
        self::assertSame(
            [
                'employeeId' => $byName['Anna']['employeeId'],
                'name' => 'Anna',
                'contractType' => 'part_time',
                'maxWeeklyHours' => 20,
                'publishedHours' => 6,
                'draftHours' => 4,
                'totalHours' => 10,
            ],
            $byName['Anna'],
        );
        self::assertSame([8, 0, 8, 40], [$byName['Ben']['publishedHours'], $byName['Ben']['draftHours'], $byName['Ben']['totalHours'], $byName['Ben']['maxWeeklyHours']]);
    }

    public function testAnEmployeeGetsOnlyTheirOwnPublishedHours(): void
    {
        $this->call('GET', '/api/hours?month=2031-02', null, $this->employeeToken());

        self::assertResponseStatusCodeSame(200);
        $rows = $this->body()['rows'];
        self::assertSame(['Anna'], array_column($rows, 'name'));
        self::assertSame(6, $rows[0]['publishedHours']);
        self::assertNull($rows[0]['draftHours']);
        self::assertSame(6, $rows[0]['totalHours']);
    }

    public function testTheMonthDefaultsToTheCurrentOne(): void
    {
        $this->call('GET', '/api/hours', null, $this->managerToken());

        self::assertResponseStatusCodeSame(200);
        self::assertSame((new \DateTimeImmutable())->format('Y-m'), $this->body()['month']);
    }

    public function testAMalformedMonthIs422(): void
    {
        $token = $this->managerToken();

        foreach (['abc', '2031-13', '2031-2', '2031-00'] as $month) {
            $this->call('GET', '/api/hours?month='.$month, null, $token);
            self::assertResponseStatusCodeSame(422, $month);
            self::assertSame('VALIDATION_FAILED', $this->body()['error']['code']);
        }
    }

    public function testTheManagerDownloadsACsvFileOfEveryone(): void
    {
        $this->call('GET', '/api/hours/export?month=2031-02', null, $this->managerToken());

        self::assertResponseStatusCodeSame(200);
        $response = $this->client->getResponse();
        self::assertStringStartsWith('text/csv', (string) $response->headers->get('Content-Type'));
        self::assertStringContainsString('charset=utf-8', strtolower((string) $response->headers->get('Content-Type')));
        self::assertStringContainsString('attachment; filename=hours-2031-02.csv', (string) $response->headers->get('Content-Disposition'));
        $csv = (string) $response->getContent();
        self::assertStringStartsWith("\xEF\xBB\xBFEmployee,Contract type,Max weekly hours,Published hours,Draft hours,Total hours\r\n", $csv);
        self::assertStringContainsString("Anna,Part time,20,6,4,10\r\n", $csv);
        self::assertStringContainsString("Ben,Full time,40,8,0,8\r\n", $csv);
    }

    public function testAnEmployeesCsvHasOnlyTheirOwnRowAndNoDraftColumns(): void
    {
        $this->call('GET', '/api/hours/export?month=2031-02', null, $this->employeeToken());

        self::assertResponseStatusCodeSame(200);
        $csv = (string) $this->client->getResponse()->getContent();
        self::assertSame(
            "\xEF\xBB\xBFEmployee,Contract type,Max weekly hours,Published hours\r\nAnna,Part time,20,6\r\n",
            $csv,
        );
    }

    public function testTheCsvOfAMalformedMonthIs422(): void
    {
        $this->call('GET', '/api/hours/export?month=nope', null, $this->managerToken());

        self::assertResponseStatusCodeSame(422);
    }

    private function roster(string $weekStart, bool $publish): Roster
    {
        $roster = new Roster(new \DateTimeImmutable($weekStart));
        if ($publish) {
            $roster->publish();
        }
        self::getContainer()->get(RosterRepository::class)->save($roster);

        return $roster;
    }

    private function shift(Roster $roster, string $date, string $start, string $end): Shift
    {
        $shift = new Shift($roster, new \DateTimeImmutable($date), new \DateTimeImmutable($start), new \DateTimeImmutable($end), Position::Barista, 1);
        self::getContainer()->get(ShiftRepository::class)->save($shift);

        return $shift;
    }

    private function assign(Shift $shift, Employee $employee): void
    {
        self::getContainer()->get(AssignmentRepository::class)->save(new Assignment($shift, $employee));
    }

    private function saveEmployee(Employee $employee): Employee
    {
        self::getContainer()->get(EmployeeRepository::class)->save($employee);

        return $employee;
    }
}

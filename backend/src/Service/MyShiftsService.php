<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Assignment;
use App\Entity\User;
use App\Repository\AssignmentRepository;
use App\Repository\EmployeeRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;

/** What the signed-in employee works from now on: their own shifts in published rosters. */
class MyShiftsService
{
    public function __construct(
        private readonly AssignmentRepository $assignments,
        private readonly EmployeeRepository $employees,
        private readonly Security $security,
        private readonly ClockInterface $clock,
    ) {
    }

    /**
     * The signed-in employee's assignments that have not ended, in time order.
     * A login without an employee profile has none.
     *
     * @return list<Assignment>
     */
    public function upcoming(): array
    {
        $user = $this->security->getUser();
        $employee = $user instanceof User ? $this->employees->findOneByUser($user) : null;
        if (null === $employee) {
            return [];
        }

        return $this->assignments->findUpcomingOfEmployee($employee, $this->clock->now());
    }

    /**
     * The same upcoming shifts, each with the planned minutes of its whole
     * Monday to Sunday week: every shift of the employee in that week, the ones
     * already over included, and an overnight shift in full in the week it starts
     * (the same counting as the weekly cap rule). A roster is one week, so a week's
     * shifts are exactly the shifts of its roster.
     *
     * @return list<MyShift>
     */
    public function upcomingWithWeekHours(): array
    {
        $upcoming = $this->upcoming();
        if ([] === $upcoming) {
            return [];
        }

        $weeks = array_map(static fn (Assignment $a): \DateTimeImmutable => $a->getShift()->getRoster()->getWeekStart(), $upcoming);
        $minutesPerWeek = [];
        foreach ($this->assignments->findShiftsOfEmployeeBetweenDates($upcoming[0]->getEmployee(), min($weeks), max($weeks)->modify('+6 days')) as $shift) {
            $week = $shift->getRoster()->getWeekStart()->format('Y-m-d');
            $minutesPerWeek[$week] = ($minutesPerWeek[$week] ?? 0) + $shift->getDurationInMinutes();
        }

        return array_map(
            static fn (Assignment $a): MyShift => new MyShift($a, $minutesPerWeek[$a->getShift()->getRoster()->getWeekStart()->format('Y-m-d')] ?? 0),
            $upcoming,
        );
    }
}

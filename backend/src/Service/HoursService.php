<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Assignment;
use App\Entity\Employee;
use App\Entity\User;
use App\Repository\AssignmentRepository;
use App\Repository\EmployeeRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;

/**
 * Planned hours per employee for one month (SPEC feature 8). A shift counts for the
 * month it starts in; an overnight shift counts in full there. A manager sees
 * everyone, with published and draft hours apart; an employee sees only their
 * own published hours.
 */
class HoursService
{
    public function __construct(
        private readonly AssignmentRepository $assignments,
        private readonly EmployeeRepository $employees,
        private readonly Security $security,
        private readonly ClockInterface $clock,
    ) {
    }

    /** The asked-for month ("2031-02"), or the current month when none was given. */
    public function resolveMonth(?string $month): string
    {
        return $month ?? $this->clock->now()->format('Y-m');
    }

    /**
     * Managers get every employee's published and draft hours; an employee gets only their own published hours; a login without an employee gets an empty list.
     *
     * @param string $month "YYYY-MM"
     *
     * @return list<HoursRow> by employee name
     */
    public function overview(string $month): array
    {
        $from = new \DateTimeImmutable($month.'-01');
        $to = $from->modify('last day of this month');

        if ($this->security->isGranted('ROLE_MANAGER')) {
            return $this->everyone($this->assignments->findInMonth($from, $to));
        }

        $user = $this->security->getUser();
        $me = $user instanceof User ? $this->employees->findOneByUser($user) : null;
        if (null === $me) {
            return [];
        }

        $published = 0;
        foreach ($this->assignments->findInMonth($from, $to, $me) as $assignment) {
            if ($assignment->getShift()->getRoster()->isPublished()) {
                $published += $assignment->getShift()->getDurationInMinutes();
            }
        }

        return [new HoursRow($me, $published, null)];
    }

    /**
     * Every active employee (0 hours when they have no shift) and every deactivated
     * employee who still has hours in the month.
     *
     * @param list<Assignment> $assignments
     *
     * @return list<HoursRow>
     */
    private function everyone(array $assignments): array
    {
        /** @var array<int, array{employee: Employee, published: int, draft: int}> $totals */
        $totals = [];
        foreach ($this->employees->findActiveOrderedByName() as $employee) {
            $totals[(int) $employee->getId()] = ['employee' => $employee, 'published' => 0, 'draft' => 0];
        }

        foreach ($assignments as $assignment) {
            $employee = $assignment->getEmployee();
            $key = (int) $employee->getId();
            $totals[$key] ??= ['employee' => $employee, 'published' => 0, 'draft' => 0];
            $minutes = $assignment->getShift()->getDurationInMinutes();
            $totals[$key][$assignment->getShift()->getRoster()->isPublished() ? 'published' : 'draft'] += $minutes;
        }

        $rows = array_map(
            static fn (array $t): HoursRow => new HoursRow($t['employee'], $t['published'], $t['draft']),
            array_values($totals),
        );
        usort($rows, static fn (HoursRow $a, HoursRow $b): int => strcmp($a->employee->getName(), $b->employee->getName()));

        return $rows;
    }
}

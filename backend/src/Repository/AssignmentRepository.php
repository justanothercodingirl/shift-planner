<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Assignment;
use App\Entity\Employee;
use App\Entity\Roster;
use App\Entity\Shift;
use App\Enum\RosterStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Assignment> */
class AssignmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Assignment::class);
    }

    /** Persists the entity and flushes straight away. */
    public function save(Assignment $assignment): void
    {
        $this->getEntityManager()->persist($assignment);
        $this->getEntityManager()->flush();
    }

    /** Deletes the entity and flushes straight away. */
    public function remove(Assignment $assignment): void
    {
        $this->getEntityManager()->remove($assignment);
        $this->getEntityManager()->flush();
    }

    /**
     * True if the employee already has an assignment on this shift (the ALREADY_ASSIGNED rule).
     */
    public function isAssigned(Shift $shift, Employee $employee): bool
    {
        return null !== $this->findOneBy(['shift' => $shift, 'employee' => $employee]);
    }

    /** Counts the people assigned to the shift (the SHIFT_FULL rule). */
    public function countForShift(Shift $shift): int
    {
        return $this->count(['shift' => $shift]);
    }

    /**
     * Returns the shift's assignments with the employees loaded, ordered by employee name.
     *
     * @return list<Assignment>
     */
    public function findByShift(Shift $shift): array
    {
        return $this->createQueryBuilder('a')
            ->addSelect('e')
            ->join('a.employee', 'e')
            ->where('a.shift = :shift')
            ->setParameter('shift', $shift)
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Every shift the employee is assigned to whose date is inside the range
     * (both ends included), by date and start time. Looks across roster weeks:
     * it never filters by roster.
     *
     * @return list<Shift>
     */
    public function findShiftsOfEmployeeBetweenDates(
        Employee $employee,
        \DateTimeImmutable $from,
        \DateTimeImmutable $to,
    ): array {
        return $this->getEntityManager()->createQueryBuilder()
            ->select('s')
            ->from(Shift::class, 's')
            ->join(Assignment::class, 'a', 'WITH', 'a.shift = s')
            ->where('a.employee = :employee')
            ->andWhere('s.date >= :from')
            ->andWhere('s.date <= :to')
            ->setParameter('employee', $employee)
            ->setParameter('from', $from, Types::DATE_IMMUTABLE)
            ->setParameter('to', $to, Types::DATE_IMMUTABLE)
            ->orderBy('s.date', 'ASC')
            ->addOrderBy('s.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * The employee's own shifts in published rosters that have not ended yet (a
     * shift that is running right now still counts), in time order. Looks across
     * roster weeks. Drafts are never included: employees do not see them.
     *
     * @return list<Assignment>
     */
    public function findUpcomingOfEmployee(Employee $employee, \DateTimeImmutable $now): array
    {
        // An overnight shift that is still running started yesterday, so look one day back.
        $assignments = $this->createQueryBuilder('a')
            ->addSelect('s', 'r')
            ->join('a.shift', 's')
            ->join('s.roster', 'r')
            ->where('a.employee = :employee')
            ->andWhere('r.status = :published')
            ->andWhere('s.date >= :from')
            ->setParameter('employee', $employee)
            ->setParameter('published', RosterStatus::Published)
            ->setParameter('from', $now->modify('-1 day'), Types::DATE_IMMUTABLE)
            ->orderBy('s.date', 'ASC')
            ->addOrderBy('s.startTime', 'ASC')
            ->getQuery()
            ->getResult();

        return array_values(array_filter(
            $assignments,
            static fn (Assignment $assignment): bool => $assignment->getShift()->getEndsAt() > $now,
        ));
    }

    /**
     * The assignments of every shift that starts between the two dates (both
     * included), in draft and published rosters, with shift, roster and employee
     * loaded together. Optionally only one employee's. Ordered by employee name,
     * then date and start time. A shift counts for the month it starts in.
     *
     * @return list<Assignment>
     */
    public function findInMonth(\DateTimeImmutable $from, \DateTimeImmutable $to, ?Employee $employee = null): array
    {
        $query = $this->createQueryBuilder('a')
            ->addSelect('s', 'r', 'e')
            ->join('a.shift', 's')
            ->join('s.roster', 'r')
            ->join('a.employee', 'e')
            ->where('s.date >= :from')
            ->andWhere('s.date <= :to')
            ->setParameter('from', $from, Types::DATE_IMMUTABLE)
            ->setParameter('to', $to, Types::DATE_IMMUTABLE)
            ->orderBy('e.name', 'ASC')
            ->addOrderBy('s.date', 'ASC')
            ->addOrderBy('s.startTime', 'ASC');
        if (null !== $employee) {
            $query->andWhere('a.employee = :employee')->setParameter('employee', $employee);
        }

        return array_values($query->getQuery()->getResult());
    }

    /**
     * Loads all assignments of all shifts in a roster in one query, ordered by employee name.
     *
     * @return list<Assignment> all assignments of all shifts in the roster, in one query
     */
    public function findByRoster(Roster $roster): array
    {
        return $this->createQueryBuilder('a')
            ->addSelect('e', 's')
            ->join('a.employee', 'e')
            ->join('a.shift', 's')
            ->where('s.roster = :roster')
            ->setParameter('roster', $roster)
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Roster;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Roster> */
class RosterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Roster::class);
    }

    /** Persists the entity and flushes straight away. */
    public function save(Roster $roster): void
    {
        $this->getEntityManager()->persist($roster);
        $this->getEntityManager()->flush();
    }

    /** Finds the roster whose Monday is the given date, or null. */
    public function findOneByWeekStart(\DateTimeImmutable $weekStart): ?Roster
    {
        return $this->findOneBy(['weekStart' => $weekStart]);
    }

    /**
     * Returns all rosters ordered by week start, newest first.
     *
     * @return list<Roster>
     */
    public function findAllNewestFirst(): array
    {
        return $this->findBy([], ['weekStart' => 'DESC']);
    }

    /** Deletes the entity and flushes straight away. */
    public function remove(Roster $roster): void
    {
        $this->getEntityManager()->remove($roster);
        $this->getEntityManager()->flush();
    }
}

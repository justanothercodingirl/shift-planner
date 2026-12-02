<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Roster;
use App\Entity\Shift;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Shift> */
class ShiftRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Shift::class);
    }

    /** Persists the entity and flushes straight away. */
    public function save(Shift $shift): void
    {
        $this->getEntityManager()->persist($shift);
        $this->getEntityManager()->flush();
    }

    /**
     * Returns a roster's shifts ordered by date, then start time.
     *
     * @return list<Shift>
     */
    public function findByRosterOrdered(Roster $roster): array
    {
        return $this->findBy(['roster' => $roster], ['date' => 'ASC', 'startTime' => 'ASC']);
    }

    /** Deletes the entity and flushes straight away. */
    public function remove(Shift $shift): void
    {
        $this->getEntityManager()->remove($shift);
        $this->getEntityManager()->flush();
    }
}

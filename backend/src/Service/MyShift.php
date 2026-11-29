<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Assignment;

/**
 * One of an employee's upcoming shifts together with the planned minutes of the
 * whole week it belongs to (past shifts of that week included), for the weekly
 * hours bar on "My shifts".
 */
final readonly class MyShift
{
    public function __construct(
        public Assignment $assignment,
        public int $weekMinutes,
    ) {
    }

    /** The employee's contract maximum per week, in hours. */
    public function maxWeeklyHours(): int
    {
        return $this->assignment->getEmployee()->getMaxWeeklyHours();
    }
}

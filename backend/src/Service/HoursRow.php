<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Employee;

/**
 * One line of the hours overview: an employee's planned minutes in one month.
 * draftMinutes is null when the viewer may not see drafts (an employee sees only
 * their own published hours).
 */
final readonly class HoursRow
{
    public function __construct(
        public Employee $employee,
        public int $publishedMinutes,
        public ?int $draftMinutes,
    ) {
    }

    public function totalMinutes(): int
    {
        return $this->publishedMinutes + ($this->draftMinutes ?? 0);
    }
}

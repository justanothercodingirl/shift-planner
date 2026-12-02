<?php

declare(strict_types=1);

namespace App\Rule;

use App\Entity\Employee;
use App\Entity\Shift;
use App\Repository\AssignmentRepository;

/** A shift takes at most "headcount" people. */
final class ShiftFullRule implements ShiftRule
{
    public function __construct(private readonly AssignmentRepository $assignments)
    {
    }

    /**
     * Returns SHIFT_FULL once the number of assignments has reached the shift's headcount, otherwise null.
     */
    public function check(Employee $employee, Shift $shift): ?Violation
    {
        if ($this->assignments->countForShift($shift) < $shift->getHeadcount()) {
            return null;
        }

        $position = $shift->getRequiredPosition()->label();

        return new Violation(
            'SHIFT_FULL',
            1 === $shift->getHeadcount()
                ? sprintf('The only %s slot is already filled', $position)
                : sprintf('All %d %s slots are already filled', $shift->getHeadcount(), $position),
        );
    }
}

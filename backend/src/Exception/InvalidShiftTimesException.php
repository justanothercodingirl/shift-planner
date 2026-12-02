<?php

declare(strict_types=1);

namespace App\Exception;

final class InvalidShiftTimesException extends DomainException
{
    /** 422 SHIFT_TIMES_INVALID: the start and end of a shift are equal. */
    public function __construct(string $time)
    {
        parent::__construct(
            sprintf('A shift cannot start and end at the same time (%s).', $time),
            422,
            'SHIFT_TIMES_INVALID',
        );
    }
}

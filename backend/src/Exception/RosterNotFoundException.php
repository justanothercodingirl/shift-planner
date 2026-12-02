<?php

declare(strict_types=1);

namespace App\Exception;

final class RosterNotFoundException extends DomainException
{
    /** 404 ROSTER_NOT_FOUND: no roster has this id. */
    public static function forId(int $id): self
    {
        return new self(sprintf('Roster %d was not found.', $id), 404, 'ROSTER_NOT_FOUND');
    }

    /** 404 ROSTER_NOT_FOUND: no roster exists for this week (or the date is impossible). */
    public static function forWeek(string $weekStart): self
    {
        return new self(sprintf('No roster exists for the week starting %s.', $weekStart), 404, 'ROSTER_NOT_FOUND');
    }
}

<?php

declare(strict_types=1);

namespace App\Exception;

final class RosterNotFoundException extends DomainException
{
    public static function forId(int $id): self
    {
        return new self(sprintf('Roster %d was not found.', $id), 404, 'ROSTER_NOT_FOUND');
    }

    public static function forWeek(string $weekStart): self
    {
        return new self(sprintf('No roster exists for the week starting %s.', $weekStart), 404, 'ROSTER_NOT_FOUND');
    }
}

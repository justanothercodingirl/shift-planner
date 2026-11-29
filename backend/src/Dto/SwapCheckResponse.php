<?php

declare(strict_types=1);

namespace App\Dto;

use App\Rule\Violation;

/** The rules a colleague would break if the manager approved a swap now: empty when it would work. */
final class SwapCheckResponse
{
    /**
     * @param list<Violation> $violations
     *
     * @return array{violations: list<array{code: string, reason: string}>}
     */
    public static function from(array $violations): array
    {
        return ['violations' => array_map(static fn (Violation $violation): array => $violation->toArray(), $violations)];
    }
}

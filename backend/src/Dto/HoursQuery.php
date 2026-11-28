<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/** The optional month of the hours overview: /api/hours?month=2026-12. Without it, the current month. */
final readonly class HoursQuery
{
    public function __construct(
        #[Assert\Regex(pattern: '/^\d{4}-(0[1-9]|1[0-2])$/', message: 'This value should be a month like 2026-12.')]
        public ?string $month = null,
    ) {
    }
}

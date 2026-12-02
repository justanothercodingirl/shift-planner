<?php

declare(strict_types=1);

namespace App\Dto;

use App\Service\HoursRow;

/** The one place that decides what the hours overview looks like in API responses. */
final class HoursResponse
{
    /**
     * The overview JSON for a month; draftHours is null for rows without draft minutes (the employee view).
     *
     * @param list<HoursRow> $rows
     *
     * @return array{month: string, rows: list<array<string, mixed>>}
     */
    public static function from(string $month, array $rows): array
    {
        return [
            'month' => $month,
            'rows' => array_map(static fn (HoursRow $row): array => [
                'employeeId' => $row->employee->getId(),
                'name' => $row->employee->getName(),
                'contractType' => $row->employee->getContractType()->value,
                'maxWeeklyHours' => $row->employee->getMaxWeeklyHours(),
                'publishedHours' => self::hours($row->publishedMinutes),
                'draftHours' => null === $row->draftMinutes ? null : self::hours($row->draftMinutes),
                'totalHours' => self::hours($row->totalMinutes()),
            ], $rows),
        ];
    }

    /** 360 minutes are 6 (a whole number), 750 are 12.5, 10 are 0.17: at most two decimals. */
    private static function hours(int $minutes): int|float
    {
        return 0 === $minutes % 60 ? intdiv($minutes, 60) : round($minutes / 60, 2);
    }
}

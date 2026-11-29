<?php

declare(strict_types=1);

namespace App\Dto;

use App\Service\MyShift;

/**
 * One of the signed-in employee's own shifts, as the "My shifts" screen needs it:
 * the shift itself, the planned minutes of its whole week and the contract maximum
 * in hours (for the weekly bar).
 */
final class MyAssignmentResponse
{
    /**
     * @return array{id: int|null, shiftId: int|null, weekStart: string, date: string, startTime: string, endTime: string, requiredPosition: string, maxWeeklyHours: int, weekMinutes: int}
     */
    public static function from(MyShift $item): array
    {
        $assignment = $item->assignment;
        $shift = $assignment->getShift();

        return [
            'id' => $assignment->getId(),
            'shiftId' => $shift->getId(),
            'weekStart' => $shift->getRoster()->getWeekStart()->format('Y-m-d'),
            'date' => $shift->getDate()->format('Y-m-d'),
            'startTime' => $shift->getStartTime()->format('H:i'),
            'endTime' => $shift->getEndTime()->format('H:i'),
            'requiredPosition' => $shift->getRequiredPosition()->value,
            'maxWeeklyHours' => $item->maxWeeklyHours(),
            'weekMinutes' => $item->weekMinutes,
        ];
    }
}

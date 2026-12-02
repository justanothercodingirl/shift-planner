<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\ShiftRequest;
use App\Entity\Assignment;
use App\Entity\Roster;
use App\Entity\Shift;
use App\Exception\InvalidShiftTimesException;
use App\Exception\ShiftNotFoundException;
use App\Exception\ShiftOutsideRosterWeekException;
use App\Mail\ShiftDescription;
use App\Repository\AssignmentRepository;
use App\Repository\ShiftRepository;

class ShiftService
{
    public function __construct(
        private readonly ShiftRepository $shifts,
        private readonly RosterService $rosters,
        private readonly AssignmentRepository $assignments,
        private readonly RosterChangeNotifier $notifier,
    ) {
    }

    /** Loads a shift or throws ShiftNotFoundException. */
    public function get(int $id): Shift
    {
        return $this->shifts->find($id) ?? throw new ShiftNotFoundException($id);
    }

    /**
     * Returns the shift's assignments, ordered by employee name.
     *
     * @return list<Assignment> the people assigned to the shift
     */
    public function assignmentsOf(Shift $shift): array
    {
        return $this->assignments->findByShift($shift);
    }

    /**
     * Validates the request and adds a shift to the roster; may throw ShiftOutsideRosterWeekException or InvalidShiftTimesException (422).
     */
    public function create(int $rosterId, ShiftRequest $request): Shift
    {
        $roster = $this->rosters->get($rosterId);
        [$date, $start, $end] = $this->validated($roster, $request);

        $shift = new Shift($roster, $date, $start, $end, $request->requiredPosition, $request->headcount);
        $this->shifts->save($shift);

        return $shift;
    }

    /**
     * Validates and updates a shift, then notifies the assigned staff (published rosters only).
     */
    public function update(int $id, ShiftRequest $request): Shift
    {
        $shift = $this->get($id);
        [$date, $start, $end] = $this->validated($shift->getRoster(), $request);

        $before = ShiftDescription::of($shift);
        $shift->update($date, $start, $end, $request->requiredPosition, $request->headcount);
        $this->shifts->save($shift);
        $this->notifier->shiftChanged($shift, $before, ShiftDescription::of($shift), $this->assignments->findByShift($shift));

        return $shift;
    }

    /** Deletes a shift and its assignments, then notifies the people who were on it. */
    public function delete(int $id): void
    {
        $shift = $this->get($id);
        // Taken before removing: the assignments disappear with the shift.
        $people = $this->assignments->findByShift($shift);
        $description = ShiftDescription::of($shift);

        $this->shifts->remove($shift);
        $this->notifier->shiftDeleted($shift, $description, $people);
    }

    /**
     * Checks the shift rules and returns the parsed date, start and end.
     * A start later than the end is fine: the shift ends the next day.
     *
     * @return array{\DateTimeImmutable, \DateTimeImmutable, \DateTimeImmutable}
     */
    private function validated(Roster $roster, ShiftRequest $request): array
    {
        $date = $this->parse('!Y-m-d', $request->date);
        $start = $this->parse('!H:i', $request->startTime);
        $end = $this->parse('!H:i', $request->endTime);

        $weekStart = $roster->getWeekStart();
        $weekEnd = $weekStart->modify('+6 days');
        if ($date < $weekStart || $date > $weekEnd) {
            throw new ShiftOutsideRosterWeekException($request->date, $weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));
        }

        if ($start == $end) {
            throw new InvalidShiftTimesException($request->startTime);
        }

        return [$date, $start, $end];
    }

    /** Parses a date or time string in the given format, or throws InvalidArgumentException. */
    private function parse(string $format, string $value): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromFormat($format, $value)
            ?: throw new \InvalidArgumentException(sprintf('"%s" does not match the format %s.', $value, $format));
    }
}

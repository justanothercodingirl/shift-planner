<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\CreateRosterRequest;
use App\Entity\Assignment;
use App\Entity\Roster;
use App\Entity\Shift;
use App\Exception\RosterAlreadyExistsException;
use App\Exception\RosterAlreadyPublishedException;
use App\Exception\RosterHasNoShiftsException;
use App\Exception\RosterNotFoundException;
use App\Exception\WeekStartNotMondayException;
use App\Repository\AssignmentRepository;
use App\Repository\RosterRepository;
use App\Repository\ShiftRepository;

class RosterService
{
    public function __construct(
        private readonly RosterRepository $rosters,
        private readonly ShiftRepository $shifts,
        private readonly AssignmentRepository $assignments,
        private readonly RosterNotifier $notifier,
    ) {
    }

    /**
     * Creates a draft roster for a week; throws InvalidArgumentException (bad date), WeekStartNotMondayException or RosterAlreadyExistsException (409).
     */
    public function create(CreateRosterRequest $request): Roster
    {
        $weekStart = \DateTimeImmutable::createFromFormat('!Y-m-d', $request->weekStart)
            ?: throw new \InvalidArgumentException('weekStart must be a date in Y-m-d format.');

        if ('1' !== $weekStart->format('N')) {
            throw new WeekStartNotMondayException($request->weekStart);
        }

        if (null !== $this->rosters->findOneByWeekStart($weekStart)) {
            throw new RosterAlreadyExistsException($request->weekStart);
        }

        $roster = new Roster($weekStart);
        $this->rosters->save($roster);

        return $roster;
    }

    /**
     * Returns all rosters, newest week first.
     *
     * @return list<Roster>
     */
    public function list(): array
    {
        return $this->rosters->findAllNewestFirst();
    }

    /** Loads a roster by id or throws RosterNotFoundException. */
    public function get(int $id): Roster
    {
        return $this->rosters->find($id) ?? throw RosterNotFoundException::forId($id);
    }

    /**
     * Finds the roster for a Y-m-d Monday; an impossible date or a missing roster throws RosterNotFoundException.
     *
     * @param string $weekStart the Monday of the week, as Y-m-d
     */
    public function getByWeek(string $weekStart): Roster
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $weekStart);
        // PHP rolls an impossible date such as 2031-13-45 over into a real one; such a week has no roster.
        if (false === $date || $date->format('Y-m-d') !== $weekStart) {
            throw RosterNotFoundException::forWeek($weekStart);
        }

        return $this->rosters->findOneByWeekStart($date) ?? throw RosterNotFoundException::forWeek($weekStart);
    }

    /**
     * Publishes a draft roster. Understaffed shifts are only a warning: the
     * manager may knowingly run short (DECISIONS.md).
     */
    public function publish(int $id): PublishResult
    {
        $roster = $this->get($id);
        if ($roster->isPublished()) {
            throw new RosterAlreadyPublishedException($id);
        }

        $shifts = $this->shiftsOf($roster);
        if ([] === $shifts) {
            throw new RosterHasNoShiftsException($id);
        }

        $warnings = $this->understaffedWarnings($shifts, $this->assignmentsOf($roster));
        $roster->publish();
        $this->rosters->save($roster);
        // After saving: the mails are queued, so no mail problem can undo or delay the publishing.
        $this->notifier->notifyPublished($roster);

        return new PublishResult($roster, $warnings);
    }

    /**
     * Builds one SHIFT_UNDERSTAFFED warning for each shift with fewer people than its headcount.
     *
     * @param list<Shift>                  $shifts
     * @param array<int, list<Assignment>> $assignmentsByShift
     *
     * @return list<array{code: string, reason: string}> one warning per shift with fewer people than it needs
     */
    private function understaffedWarnings(array $shifts, array $assignmentsByShift): array
    {
        $warnings = [];
        foreach ($shifts as $shift) {
            $filled = count($assignmentsByShift[(int) $shift->getId()] ?? []);
            if ($filled >= $shift->getHeadcount()) {
                continue;
            }

            $warnings[] = ['code' => 'SHIFT_UNDERSTAFFED', 'reason' => sprintf(
                '%s %s to %s, %s: %d of %d filled',
                $shift->getDate()->format('D j M'),
                $shift->getStartTime()->format('H:i'),
                $shift->getEndTime()->format('H:i'),
                $shift->getRequiredPosition()->label(),
                $filled,
                $shift->getHeadcount(),
            )];
        }

        return $warnings;
    }

    /**
     * Returns the roster's shifts ordered by date, then start time.
     *
     * @return list<Shift>
     */
    public function shiftsOf(Roster $roster): array
    {
        return $this->shifts->findByRosterOrdered($roster);
    }

    /**
     * Groups all of the roster's assignments by shift id, in one query.
     *
     * @return array<int, list<Assignment>> the roster's assignments, keyed by shift id
     */
    public function assignmentsOf(Roster $roster): array
    {
        $byShift = [];
        foreach ($this->assignments->findByRoster($roster) as $assignment) {
            $byShift[(int) $assignment->getShift()->getId()][] = $assignment;
        }

        return $byShift;
    }
}

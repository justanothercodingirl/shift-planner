<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\CreateSwapRequest;
use App\Entity\Assignment;
use App\Entity\Employee;
use App\Entity\Shift;
use App\Entity\SwapRequest;
use App\Entity\User;
use App\Enum\SwapStatus;
use App\Exception\AssignmentNotFoundException;
use App\Exception\EmployeeInactiveException;
use App\Exception\RosterNotPublishedException;
use App\Exception\RuleViolationException;
use App\Exception\SwapAlreadyOpenException;
use App\Exception\SwapAssignmentChangedException;
use App\Exception\SwapDeclinedException;
use App\Exception\SwapNotInStateException;
use App\Exception\SwapRequestNotFoundException;
use App\Exception\SwapShiftStartedException;
use App\Exception\SwapWithYourselfException;
use App\Repository\AssignmentRepository;
use App\Repository\EmployeeRepository;
use App\Repository\SwapRequestRepository;
use App\Rule\Violation;
use App\Security\SwapRequestVoter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * A swap is a handover: an employee asks a colleague to take over one of their
 * shifts, the colleague accepts, and the manager approves (SPEC section 5). The
 * rules are checked for the colleague twice, when accepting and again when approving.
 */
class SwapService
{
    public function __construct(
        private readonly SwapRequestRepository $swaps,
        private readonly AssignmentRepository $assignments,
        private readonly EmployeeService $employees,
        private readonly EmployeeRepository $employeeRepository,
        private readonly ShiftValidator $validator,
        private readonly Security $security,
        private readonly ClockInterface $clock,
        private readonly SwapNotifier $notifier,
    ) {
    }

    /** An employee asks a colleague to take over one of their own shifts. */
    public function request(int $assignmentId, CreateSwapRequest $input): SwapRequest
    {
        $assignment = $this->assignmentToSwap($assignmentId);

        $target = $this->employees->get($input->targetEmployeeId);
        if ($target->getId() === $assignment->getEmployee()->getId()) {
            throw new SwapWithYourselfException();
        }
        if (!$target->isActive()) {
            throw new EmployeeInactiveException($target->getName());
        }

        $shift = $assignment->getShift();
        $request = new SwapRequest($shift, $assignment, $assignment->getEmployee(), $target, $this->clock->now());
        $this->swaps->save($request);
        $this->notifier->requested($request);

        return $request;
    }

    /**
     * The colleagues the owner of an assignment could ask: every other active
     * employee for whom the swap would work today, by name. It is exactly the
     * check that runs when the colleague accepts, so nobody is listed who would
     * be refused for position, an overlapping shift, rest, weekly hours or
     * availability. Refuses what asking would refuse (not the owner, a draft
     * roster, a shift that has started, a request that is already open).
     *
     * @return list<Employee>
     */
    public function candidates(int $assignmentId): array
    {
        $assignment = $this->assignmentToSwap($assignmentId);
        $owner = $assignment->getEmployee();

        return array_values(array_filter(
            $this->employeeRepository->findActiveOrderedByName(),
            fn (Employee $colleague): bool => $colleague->getId() !== $owner->getId()
                && [] === $this->violationsFor($colleague, $assignment->getShift()),
        ));
    }

    /**
     * What the manager sees on an approval card before pressing Approve: every
     * rule the colleague would break if they took the shift now, empty when the
     * handover would work. It asks what approve() asks about the rules (a request
     * that cannot be approved, a deactivated colleague, the same check as for
     * accepting) but only reads: unlike approve() it never cancels a request whose
     * assignment has changed. Manager only (checked on the route).
     *
     * @return list<Violation>
     */
    public function checkApproval(int $id): array
    {
        $request = $this->get($id);
        $this->assertCanBecome($request, SwapStatus::Approved);

        $target = $request->getTarget();
        if (!$target->isActive()) {
            throw new EmployeeInactiveException($target->getName());
        }

        return $this->violationsFor($target, $request->getShift());
    }

    /** The colleague agrees. The rules run for them now, so they hear about a problem at once. */
    public function accept(int $id): SwapRequest
    {
        $request = $this->get($id);
        $this->assertAllowed(SwapRequestVoter::ANSWER, $request);
        $this->assertCanBecome($request, SwapStatus::Accepted);
        $this->assertStillValid($request);

        $request->accept();
        $this->swaps->save($request);
        $this->notifier->accepted($request);

        return $request;
    }

    /**
     * The colleague declines a pending swap (answer voter and state checked); notifies the requester.
     */
    public function decline(int $id): SwapRequest
    {
        $request = $this->get($id);
        $this->assertAllowed(SwapRequestVoter::ANSWER, $request);
        $this->assertCanBecome($request, SwapStatus::Declined);

        $request->decline();
        $this->swaps->save($request);
        $this->notifier->declined($request);

        return $request;
    }

    /** The requester withdraws a request that is still open. */
    public function cancel(int $id): SwapRequest
    {
        $request = $this->get($id);
        $this->assertAllowed(SwapRequestVoter::CANCEL, $request);
        $this->assertCanBecome($request, SwapStatus::Cancelled);

        $wasAccepted = SwapStatus::Accepted === $request->getStatus();
        $request->cancel();
        $this->swaps->save($request);
        $this->notifier->cancelled($request, $wasAccepted);

        return $request;
    }

    /**
     * The manager approves: the rules run again for the colleague, then the same
     * assignment is handed over to them. Manager only (checked on the route).
     */
    public function approve(int $id): SwapRequest
    {
        $request = $this->get($id);
        $this->assertCanBecome($request, SwapStatus::Approved);
        $this->assertStillValid($request);

        $assignment = $request->getAssignment() ?? throw new SwapAssignmentChangedException();
        $assignment->reassignTo($request->getTarget());
        $this->assignments->save($assignment);
        $request->approve();
        $this->swaps->save($request);
        $this->notifier->approved($request);

        return $request;
    }

    /** The manager says no to an open request. Manager only (checked on the route). */
    public function reject(int $id): SwapRequest
    {
        $request = $this->get($id);
        $this->assertCanBecome($request, SwapStatus::Rejected);

        $request->reject();
        $this->swaps->save($request);
        $this->notifier->rejected($request);

        return $request;
    }

    /**
     * Managers see every request; an employee sees the ones they made or received.
     *
     * @return list<SwapRequest>
     */
    public function list(?SwapStatus $status = null): array
    {
        if ($this->security->isGranted('ROLE_MANAGER')) {
            return $this->swaps->findAllNewestFirst($status);
        }

        $user = $this->security->getUser();
        $employee = $user instanceof User ? $this->employeeRepository->findOneByUser($user) : null;
        if (null === $employee) {
            return [];
        }

        $requests = $this->swaps->findVisibleTo($employee);

        return null === $status
            ? $requests
            : array_values(array_filter($requests, static fn (SwapRequest $r): bool => $r->getStatus() === $status));
    }

    /**
     * The assignment a swap can be asked for: it exists, belongs to the signed-in
     * employee, is in a published roster, has not started, and has no open request.
     */
    private function assignmentToSwap(int $assignmentId): Assignment
    {
        $assignment = $this->assignments->find($assignmentId) ?? throw new AssignmentNotFoundException($assignmentId);
        $this->assertAllowed(SwapRequestVoter::REQUEST, $assignment);

        if (!$assignment->getShift()->getRoster()->isPublished()) {
            throw new RosterNotPublishedException();
        }
        $this->assertNotStarted($assignment->getShift());
        if (null !== $this->swaps->findOpenForAssignment($assignment)) {
            throw new SwapAlreadyOpenException();
        }

        return $assignment;
    }

    /** Loads a swap request or throws SwapRequestNotFoundException. */
    private function get(int $id): SwapRequest
    {
        return $this->swaps->find($id) ?? throw new SwapRequestNotFoundException($id);
    }

    /** Throws AccessDeniedException unless the voter grants the attribute on the subject. */
    private function assertAllowed(string $attribute, object $subject): void
    {
        if (!$this->security->isGranted($attribute, $subject)) {
            throw new AccessDeniedException();
        }
    }

    /** A declined request has its own answer when someone tries to approve it. */
    private function assertCanBecome(SwapRequest $request, SwapStatus $next): void
    {
        if ($request->getStatus()->canMoveTo($next)) {
            return;
        }

        throw SwapStatus::Declined === $request->getStatus() && SwapStatus::Approved === $next ? new SwapDeclinedException() : new SwapNotInStateException($request->getStatus(), $next);
    }

    /** What must still be true when the colleague accepts and when the manager approves. */
    private function assertStillValid(SwapRequest $request): void
    {
        $this->assertAssignmentUnchanged($request);
        $this->assertNotStarted($request->getShift());
        $this->assertColleagueMayWork($request);
    }

    /** If the shift was taken off the requester or given to someone else meanwhile, the request is cancelled. */
    private function assertAssignmentUnchanged(SwapRequest $request): void
    {
        $assignment = $request->getAssignment();
        if (null !== $assignment && null !== $assignment->getId() && $assignment->getEmployee()->getId() === $request->getRequester()->getId()) {
            return;
        }

        $request->cancel();
        $this->swaps->save($request);
        $this->notifier->cancelledBecauseShiftChanged($request);

        throw new SwapAssignmentChangedException();
    }

    /** Throws SwapShiftStartedException (422) if the shift's start is not in the future. */
    private function assertNotStarted(Shift $shift): void
    {
        if ($shift->getStartsAt() <= $this->clock->now()) {
            throw new SwapShiftStartedException();
        }
    }

    /**
     * Runs every rule for the colleague. SHIFT_FULL is left out: the requester is
     * still on the shift until the manager approves, and a handover keeps the headcount.
     */
    private function assertColleagueMayWork(SwapRequest $request): void
    {
        $target = $request->getTarget();
        if (!$target->isActive()) {
            throw new EmployeeInactiveException($target->getName());
        }

        $violations = $this->violationsFor($target, $request->getShift());
        if ([] !== $violations) {
            throw new RuleViolationException($violations);
        }
    }

    /**
     * Every rule broken if this colleague took the shift. SHIFT_FULL is left out:
     * the requester is still on the shift until the manager approves, and a
     * handover keeps the headcount. Used for the candidate list and for accepting
     * and approving, so they can never disagree.
     *
     * @return list<Violation>
     */
    private function violationsFor(Employee $colleague, Shift $shift): array
    {
        return array_values(array_filter(
            $this->validator->validate($colleague, $shift),
            static fn (Violation $violation): bool => 'SHIFT_FULL' !== $violation->code,
        ));
    }
}

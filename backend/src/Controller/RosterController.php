<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\CreateRosterRequest;
use App\Dto\RosterResponse;
use App\Entity\Roster;
use App\Service\RosterService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/rosters')]
#[IsGranted('ROLE_MANAGER')]
final class RosterController
{
    public function __construct(private readonly RosterService $rosters)
    {
    }

    /** GET /api/rosters: lists all rosters, newest week first, without shifts. */
    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return new JsonResponse(array_map(RosterResponse::from(...), $this->rosters->list()));
    }

    /** GET /api/rosters/{id}: one roster with its shifts and their assignments. */
    #[Route('/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        return $this->withShifts($this->rosters->get($id));
    }

    // The week view knows a Monday, not an id, so it can fetch a week in one request.
    #[Route('/{weekStart}', requirements: ['weekStart' => '\d{4}-\d{2}-\d{2}'], methods: ['GET'])]
    public function showWeek(string $weekStart): JsonResponse
    {
        return $this->withShifts($this->rosters->getByWeek($weekStart));
    }

    /** Builds the roster JSON including its shifts and their assignments. */
    private function withShifts(Roster $roster): JsonResponse
    {
        return new JsonResponse(RosterResponse::withShifts(
            $roster,
            $this->rosters->shiftsOf($roster),
            $this->rosters->assignmentsOf($roster),
        ));
    }

    /**
     * POST /api/rosters/{id}/publish: publishes a draft and returns it with the understaffed-shift warnings.
     */
    #[Route('/{id}/publish', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function publish(int $id): JsonResponse
    {
        $result = $this->rosters->publish($id);

        return new JsonResponse(RosterResponse::withWarnings(
            $result->roster,
            $this->rosters->shiftsOf($result->roster),
            $this->rosters->assignmentsOf($result->roster),
            $result->warnings,
        ));
    }

    /** POST /api/rosters: creates an empty draft roster for a Monday; 201. */
    #[Route('', methods: ['POST'])]
    public function create(#[MapRequestPayload] CreateRosterRequest $request): JsonResponse
    {
        return new JsonResponse(
            RosterResponse::withShifts($this->rosters->create($request), []),
            Response::HTTP_CREATED,
        );
    }
}

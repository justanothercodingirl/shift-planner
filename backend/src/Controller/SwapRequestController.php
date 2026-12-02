<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\CreateSwapRequest;
use App\Dto\SwapCandidateResponse;
use App\Dto\SwapCheckResponse;
use App\Dto\SwapListQuery;
use App\Dto\SwapRequestResponse;
use App\Service\SwapService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** Who may do what is decided in SwapRequestVoter (through the service) and by ROLE_MANAGER on approve and reject. */
final class SwapRequestController
{
    public function __construct(private readonly SwapService $swaps)
    {
    }

    /**
     * POST /api/assignments/{id}/swap-requests: asks a colleague to take over the shift; 201.
     */
    #[Route('/api/assignments/{id}/swap-requests', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function request(int $id, #[MapRequestPayload] CreateSwapRequest $input): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->request($id, $input)), Response::HTTP_CREATED);
    }

    /**
     * GET /api/assignments/{id}/swap-candidates: the colleagues who could take the shift without breaking a rule.
     */
    #[Route('/api/assignments/{id}/swap-candidates', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function candidates(int $id): JsonResponse
    {
        return new JsonResponse(array_map(SwapCandidateResponse::from(...), $this->swaps->candidates($id)));
    }

    /**
     * GET /api/swap-requests: the requests the caller may see, optionally filtered by status.
     */
    #[Route('/api/swap-requests', methods: ['GET'])]
    public function list(#[MapQueryString] SwapListQuery $query = new SwapListQuery()): JsonResponse
    {
        return new JsonResponse(array_map(SwapRequestResponse::from(...), $this->swaps->list($query->status)));
    }

    /**
     * GET /api/swap-requests/{id}/check (manager only): the rule violations that would block approval right now.
     */
    #[Route('/api/swap-requests/{id}/check', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_MANAGER')]
    public function check(int $id): JsonResponse
    {
        return new JsonResponse(SwapCheckResponse::from($this->swaps->checkApproval($id)));
    }

    /**
     * POST /api/swap-requests/{id}/accept: the colleague accepts after the rules are checked again.
     */
    #[Route('/api/swap-requests/{id}/accept', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function accept(int $id): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->accept($id)));
    }

    /** POST /api/swap-requests/{id}/decline: the colleague declines. */
    #[Route('/api/swap-requests/{id}/decline', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function decline(int $id): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->decline($id)));
    }

    /** POST /api/swap-requests/{id}/cancel: the requester withdraws an open request. */
    #[Route('/api/swap-requests/{id}/cancel', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function cancel(int $id): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->cancel($id)));
    }

    /**
     * POST /api/swap-requests/{id}/approve (manager only): checks the rules again, then hands the assignment over.
     */
    #[Route('/api/swap-requests/{id}/approve', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_MANAGER')]
    public function approve(int $id): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->approve($id)));
    }

    /** POST /api/swap-requests/{id}/reject (manager only): rejects an open request. */
    #[Route('/api/swap-requests/{id}/reject', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_MANAGER')]
    public function reject(int $id): JsonResponse
    {
        return new JsonResponse(SwapRequestResponse::from($this->swaps->reject($id)));
    }
}

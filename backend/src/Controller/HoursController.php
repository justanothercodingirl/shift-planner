<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\HoursQuery;
use App\Dto\HoursResponse;
use App\Export\HoursCsvWriter;
use App\Service\HoursService;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

/** Open to every login: the service decides what each role gets to see (a manager everyone, an employee themselves). */
final class HoursController
{
    public function __construct(
        private readonly HoursService $hours,
        private readonly HoursCsvWriter $csv,
    ) {
    }

    /**
     * GET /api/hours?month=YYYY-MM (default: this month): planned hours, scoped by role in the service.
     */
    #[Route('/api/hours', methods: ['GET'])]
    public function overview(#[MapQueryString] HoursQuery $query = new HoursQuery()): JsonResponse
    {
        $month = $this->hours->resolveMonth($query->month);

        return new JsonResponse(HoursResponse::from($month, $this->hours->overview($month)));
    }

    /**
     * GET /api/hours/export?month=YYYY-MM: the same overview as a CSV download named hours-YYYY-MM.csv.
     */
    #[Route('/api/hours/export', methods: ['GET'])]
    public function export(#[MapQueryString] HoursQuery $query = new HoursQuery()): Response
    {
        $month = $this->hours->resolveMonth($query->month);
        $response = new Response($this->csv->write($this->hours->overview($month)));
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', HeaderUtils::makeDisposition(
            HeaderUtils::DISPOSITION_ATTACHMENT,
            sprintf('hours-%s.csv', $month),
        ));

        return $response;
    }
}

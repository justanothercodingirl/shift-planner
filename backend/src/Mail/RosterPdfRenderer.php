<?php

declare(strict_types=1);

namespace App\Mail;

use App\Entity\Assignment;
use App\Entity\Roster;
use App\Entity\Shift;
use App\Service\RosterService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * The whole roster as a PDF (A4, portrait): every day of the week, every shift with
 * its time, position and the people on it, open places marked. Only names are
 * shown, no contact details, so it can be shared among colleagues to arrange swaps.
 * The look is in RosterPdfStyle.
 */
class RosterPdfRenderer
{
    public function __construct(
        private readonly RosterService $rosters,
        #[Autowire('%kernel.cache_dir%')]
        private readonly string $cacheDir,
    ) {
    }

    /** The PDF file's bytes. */
    public function render(Roster $roster): string
    {
        $workDir = $this->cacheDir.'/dompdf';
        if (!is_dir($workDir)) {
            mkdir($workDir, 0o777, true);
        }

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('tempDir', $workDir);
        $options->set('fontCache', $workDir);

        $pdf = new Dompdf($options);
        $pdf->loadHtml($this->html($roster));
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return (string) $pdf->output();
    }

    /** The page as HTML. Everything that comes from the database is escaped. */
    public function html(Roster $roster): string
    {
        return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>'.RosterPdfStyle::css().'</style></head><body>'
            .$this->footer()
            .$this->header()
            .'<h1>Roster '.$this->e(WeekLabel::of($roster->getWeekStart())).'</h1>'
            .'<p class="legend">Monday to Sunday. Times are start to end; “+1 day” means the shift ends after midnight.</p>'
            .'<table class="roster"><thead><tr><th class="c-day">Day</th><th class="c-time">Time</th><th class="c-position">Position</th><th>People</th></tr></thead>'
            .'<tbody>'.$this->dayRowsOf($roster).'</tbody></table>'
            .'</body></html>';
    }

    private function header(): string
    {
        return '<table class="head"><tr>'
            .'<td><img src="'.RosterPdfStyle::logoDataUri().'" alt=""><span class="brand">Shift Planner</span></td>'
            .'<td class="right">Published roster</td>'
            .'</tr></table>';
    }

    /** Repeats at the bottom of every page. */
    private function footer(): string
    {
        return '<div class="foot"><table class="foot"><tr>'
            .'<td><strong class="legend-open">1 open</strong> means a position that still needs a person. Changes after publishing are emailed to the people affected.</td>'
            .'<td class="right">Open Shift Planner for swaps</td>'
            .'</tr></table></div>';
    }

    /** The seven days, Monday first, as table rows. */
    private function dayRowsOf(Roster $roster): string
    {
        $shifts = $this->rosters->shiftsOf($roster);
        $assignments = $this->rosters->assignmentsOf($roster);

        $rows = '';
        for ($offset = 0; $offset < 7; ++$offset) {
            $day = $roster->getWeekStart()->modify(sprintf('+%d days', $offset));
            $dayShifts = array_values(array_filter(
                $shifts,
                static fn (Shift $shift): bool => $shift->getDate()->format('Y-m-d') === $day->format('Y-m-d'),
            ));
            $rows .= $this->dayRows($day, $dayShifts, $assignments);
        }

        return $rows;
    }

    /**
     * Table rows for one day: the day name on the first row only and no merged cells (dompdf loses them across page breaks).
     *
     * @param list<Shift>                  $dayShifts
     * @param array<int, list<Assignment>> $assignments by shift id
     */
    private function dayRows(\DateTimeImmutable $day, array $dayShifts, array $assignments): string
    {
        $label = $this->e($day->format('D j M'));
        if ([] === $dayShifts) {
            return '<tr class="day-start"><td class="day">'.$label.'</td><td colspan="3" class="none">no shifts</td></tr>';
        }

        $rows = '';
        foreach ($dayShifts as $index => $shift) {
            // No merged cell: dompdf loses it when a day runs onto the next page.
            $dayCell = '<td class="day">'.(0 === $index ? $label : '').'</td>';
            $rows .= '<tr'.(0 === $index ? ' class="day-start"' : '').'>'.$dayCell
                .'<td>'.$this->timeOf($shift).'</td>'
                .'<td>'.$this->e(ucfirst($shift->getRequiredPosition()->label())).'</td>'
                .'<td>'.$this->peopleOf($shift, $assignments[(int) $shift->getId()] ?? []).'</td>'
                .'</tr>';
        }

        return $rows;
    }

    /** "09:00–17:00", with the "+1 day" tag when the shift ends after midnight. */
    private function timeOf(Shift $shift): string
    {
        $start = $shift->getStartTime()->format('H:i');
        $end = $shift->getEndTime()->format('H:i');

        return $this->e($start.'–'.$end).($end < $start ? ' <span class="next-day">+1 day</span>' : '');
    }

    /**
     * The names working a shift, plus "N open" when it is short of people.
     *
     * @param list<Assignment> $assignments
     */
    private function peopleOf(Shift $shift, array $assignments): string
    {
        $names = array_map(
            fn (Assignment $assignment): string => $this->e($assignment->getEmployee()->getName()),
            $assignments,
        );
        $open = $shift->getHeadcount() - count($assignments);
        if ($open > 0) {
            $names[] = '<strong class="open">'.$open.' open</strong>';
        }

        return implode(', ', $names);
    }

    private function e(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

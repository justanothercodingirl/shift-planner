<?php

declare(strict_types=1);

namespace App\Export;

use App\Service\HoursRow;

/**
 * Writes the hours overview as a CSV file for Excel and similar tools: comma
 * separated, a dot as the decimal mark, lines ended with CRLF, and a UTF-8 byte
 * order mark so names with umlauts open correctly. Cells that could be read as a
 * spreadsheet formula are defused (CSV injection).
 */
final class HoursCsvWriter
{
    private const BOM = "\xEF\xBB\xBF";
    private const FORMULA_STARTS = ['=', '+', '-', '@', "\t", "\r"];

    /**
     * Rows of a manager have draft hours and get the published, draft and total
     * columns; rows of an employee (no draft hours) only get the published hours.
     *
     * @param list<HoursRow> $rows
     */
    public function write(array $rows): string
    {
        $withDraft = [] !== $rows && null !== $rows[0]->draftMinutes;
        $header = ['Employee', 'Contract type', 'Max weekly hours', 'Published hours'];
        if ($withDraft) {
            array_push($header, 'Draft hours', 'Total hours');
        }

        $lines = [$this->line($header)];
        foreach ($rows as $row) {
            $cells = [
                $row->employee->getName(),
                ucfirst(str_replace('_', ' ', $row->employee->getContractType()->value)),
                (string) $row->employee->getMaxWeeklyHours(),
                $this->hours($row->publishedMinutes),
            ];
            if ($withDraft) {
                array_push($cells, $this->hours($row->draftMinutes ?? 0), $this->hours($row->totalMinutes()));
            }
            $lines[] = $this->line($cells);
        }

        return self::BOM.implode("\r\n", $lines)."\r\n";
    }

    /** 360 minutes become "6", 750 become "12.5", 10 become "0.17": a dot, at most two decimals. */
    private function hours(int $minutes): string
    {
        return rtrim(rtrim(number_format($minutes / 60, 2, '.', ''), '0'), '.');
    }

    /**
     * Joins the escaped cells of one row with commas.
     *
     * @param list<string> $cells
     */
    private function line(array $cells): string
    {
        return implode(',', array_map($this->cell(...), $cells));
    }

    /**
     * Quotes a cell holding a comma, quote or line break, and puts a ' before a leading = + - @ (CSV formula injection).
     */
    private function cell(string $text): string
    {
        if ('' !== $text && in_array($text[0], self::FORMULA_STARTS, true)) {
            $text = "'".$text;
        }

        return 1 === preg_match('/[",\r\n]/', $text) ? '"'.str_replace('"', '""', $text).'"' : $text;
    }
}

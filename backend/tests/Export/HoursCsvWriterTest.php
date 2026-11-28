<?php

declare(strict_types=1);

namespace App\Tests\Export;

use App\Entity\Employee;
use App\Entity\User;
use App\Enum\ContractType;
use App\Enum\Position;
use App\Enum\UserRole;
use App\Export\HoursCsvWriter;
use App\Service\HoursRow;
use PHPUnit\Framework\TestCase;

final class HoursCsvWriterTest extends TestCase
{
    public function testTheFileStartsWithAByteOrderMarkSoExcelReadsUmlauts(): void
    {
        $csv = (new HoursCsvWriter())->write([$this->row('Anna', 360, 240)]);

        self::assertStringStartsWith("\xEF\xBB\xBF", $csv);
    }

    public function testManagerRowsHaveThePublishedDraftAndTotalColumns(): void
    {
        $csv = (new HoursCsvWriter())->write([$this->row('Anna', 360, 240), $this->row('Ben', 0, 0)]);

        self::assertSame(
            "\xEF\xBB\xBFEmployee,Contract type,Max weekly hours,Published hours,Draft hours,Total hours\r\n"
            ."Anna,Part time,20,6,4,10\r\n"
            ."Ben,Part time,20,0,0,0\r\n",
            $csv,
        );
    }

    public function testAnEmployeesFileHasNoDraftColumns(): void
    {
        $csv = (new HoursCsvWriter())->write([$this->row('Anna', 360, null)]);

        self::assertSame(
            "\xEF\xBB\xBFEmployee,Contract type,Max weekly hours,Published hours\r\n"
            ."Anna,Part time,20,6\r\n",
            $csv,
        );
    }

    public function testHoursUseADotAndAtMostTwoDecimals(): void
    {
        $csv = (new HoursCsvWriter())->write([$this->row('Anna', 750, 15), $this->row('Ben', 375, 10)]);

        self::assertStringContainsString("Anna,Part time,20,12.5,0.25,12.75\r\n", $csv);
        self::assertStringContainsString("Ben,Part time,20,6.25,0.17,6.42\r\n", $csv);
    }

    public function testTextWithCommasQuotesAndLineBreaksIsQuoted(): void
    {
        $csv = (new HoursCsvWriter())->write([
            $this->row('Müller, Anna "Ann"', 60, 0),
            $this->row("Line\nBreak", 60, 0),
        ]);

        self::assertStringContainsString("\"Müller, Anna \"\"Ann\"\"\",Part time,20,1,0,1\r\n", $csv);
        self::assertStringContainsString("\"Line\nBreak\",Part time,20,1,0,1\r\n", $csv);
    }

    public function testANameThatLooksLikeAFormulaIsDefused(): void
    {
        $csv = (new HoursCsvWriter())->write([
            $this->row('=SUM(1,2)', 60, 0),
            $this->row('+1', 60, 0),
            $this->row('-1', 60, 0),
            $this->row('@cmd', 60, 0),
            $this->row("\tTab", 60, 0),
        ]);

        self::assertStringContainsString("\"'=SUM(1,2)\",", $csv);
        self::assertStringContainsString("\r\n'+1,", $csv);
        self::assertStringContainsString("\r\n'-1,", $csv);
        self::assertStringContainsString("\r\n'@cmd,", $csv);
        self::assertStringContainsString("\r\n'\tTab,", $csv);
        self::assertStringNotContainsString("\r\n=", $csv);
    }

    public function testNoRowsGiveJustTheHeader(): void
    {
        $csv = (new HoursCsvWriter())->write([]);

        self::assertSame("\xEF\xBB\xBFEmployee,Contract type,Max weekly hours,Published hours\r\n", $csv);
    }

    private function row(string $name, int $publishedMinutes, ?int $draftMinutes): HoursRow
    {
        $employee = new Employee(new User('x@example.com', 'hash', UserRole::Employee), $name, Position::Barista, ContractType::PartTime, 20);

        return new HoursRow($employee, $publishedMinutes, $draftMinutes);
    }
}

<?php

declare(strict_types=1);

namespace App\Tests\Mail;

use App\Enum\Position;
use App\Mail\RosterPdfRenderer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class RosterPdfRendererTest extends KernelTestCase
{
    use RosterTestData;

    private EntityManagerInterface $em;
    private RosterPdfRenderer $renderer;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = self::getContainer();
        $this->em = $container->get(EntityManagerInterface::class);
        $this->renderer = $container->get(RosterPdfRenderer::class);
        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->em->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testTheHeadingNamesTheWeek(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        self::assertStringContainsString('Roster 3 Feb – 9 Feb 2031', $html);
    }

    public function testEveryDayOfTheWeekIsListedEvenWithoutShifts(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        foreach (['Mon 3 Feb', 'Tue 4 Feb', 'Wed 5 Feb', 'Thu 6 Feb', 'Fri 7 Feb', 'Sat 8 Feb', 'Sun 9 Feb'] as $day) {
            self::assertStringContainsString($day, $html);
        }
    }

    public function testEveryShiftShowsItsTimesPositionAndPeople(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        self::assertStringContainsString('08:00–14:00', $html);
        self::assertStringContainsString('Barista', $html);
        self::assertStringContainsString('Anna', $html);
        self::assertStringContainsString('18:00–02:00', $html);
        self::assertStringContainsString('Service', $html);
        self::assertStringContainsString('Ben', $html);
        self::assertStringContainsString('10:00–16:00', $html);
        self::assertStringContainsString('Kitchen', $html);
    }

    public function testOvernightShiftsAreMarked(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        // Only Ben's night shift ends after midnight; the legend explains the tag in words.
        self::assertSame(1, substr_count($html, '<span class="next-day">+1 day</span>'));
    }

    public function testOpenPlacesAreShown(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        // Monday morning: one of two places is open; Wednesday kitchen: its only place.
        self::assertSame(2, substr_count($html, '<strong class="open">1 open</strong>'));
    }

    public function testTheHeaderNamesTheProductAndCarriesTheLogo(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        self::assertStringContainsString('Shift Planner', $html);
        self::assertStringContainsString('Published roster', $html);
        self::assertStringContainsString('data:image/svg+xml;base64,', $html);
    }

    public function testTheLegendExplainsTheTimes(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        self::assertStringContainsString('Monday to Sunday. Times are start to end; “+1 day” means the shift ends after midnight.', $html);
    }

    public function testTheFooterExplainsOpenPlacesAndPointsToTheApp(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        self::assertStringContainsString('means a position that still needs a person. Changes after publishing are emailed to the people affected.', $html);
        self::assertStringContainsString('Open Shift Planner for swaps', $html);
    }

    public function testADayWithoutShiftsSaysSo(): void
    {
        $html = $this->renderer->html($this->createRoster()['roster']);

        // Tuesday has no shift in the test roster.
        self::assertStringContainsString('class="none">no shifts</td>', $html);
    }

    public function testNamesAreEscapedSoTheyCannotInjectMarkup(): void
    {
        $data = $this->createRoster();
        $shift = $this->createShift($data['roster'], '2031-02-04', '09:00', '12:00', Position::Bar, 1);
        $this->assign($shift, $this->createEmployee('Zoe <script>alert(1)</script> & Co', Position::Bar));

        $html = $this->renderer->html($data['roster']);

        self::assertStringContainsString('Zoe &lt;script&gt;alert(1)&lt;/script&gt; &amp; Co', $html);
        self::assertStringNotContainsString('<script>', $html);
    }

    public function testRenderProducesARealPdf(): void
    {
        $pdf = $this->renderer->render($this->createRoster()['roster']);

        self::assertStringStartsWith('%PDF', $pdf);
        self::assertGreaterThan(1000, strlen($pdf));
    }

    public function testThePageIsA4Portrait(): void
    {
        $pdf = $this->renderer->render($this->createRoster()['roster']);

        self::assertSame(1, preg_match('/\/MediaBox\s*\[\s*0(?:\.0+)?\s+0(?:\.0+)?\s+([\d.]+)\s+([\d.]+)\s*\]/', $pdf, $box));
        self::assertEqualsWithDelta(595, (float) $box[1], 1.0);
        self::assertEqualsWithDelta(842, (float) $box[2], 1.0);
    }

    public function testAVeryFullWeekRunsOverToASecondPage(): void
    {
        $data = $this->createRoster();
        for ($i = 0; $i < 70; ++$i) {
            $day = sprintf('2031-02-%02d', 3 + ($i % 7));
            $this->createShift($data['roster'], $day, '08:00', '14:00', Position::Barista, 1);
        }

        $pdf = $this->renderer->render($data['roster']);

        self::assertStringStartsWith('%PDF', $pdf);
        self::assertGreaterThanOrEqual(2, preg_match_all('/\/Type\s*\/Page\b/', $pdf));
    }
}

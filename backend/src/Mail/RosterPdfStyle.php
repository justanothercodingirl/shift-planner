<?php

declare(strict_types=1);

namespace App\Mail;

/**
 * How the roster PDF looks: the style sheet and the logo. dompdf has no flexbox or
 * grid, so the page is made of tables; the colours are the design tokens of the
 * app (docs/DESIGN.md) written as plain values.
 */
final class RosterPdfStyle
{
    /** The Shift Planner mark: the same picture as frontend/public/favicon.svg. */
    private const LOGO_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">'
        .'<rect width="40" height="40" rx="10" fill="#c2542d"/>'
        .'<rect x="9" y="11" width="22" height="5" rx="2.5" fill="#ffffff"/>'
        .'<rect x="9" y="18" width="17" height="5" rx="2.5" fill="#ffffff"/>'
        .'<rect x="9" y="25" width="12" height="5" rx="2.5" fill="#f6c9b8"/>'
        .'</svg>';

    /** The logo as a data address, so no file is ever fetched while the PDF is made. */
    public static function logoDataUri(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode(self::LOGO_SVG);
    }

    public static function css(): string
    {
        return <<<'CSS'
            @page { margin: 20mm 18mm 28mm 18mm; }
            body { font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1f2933; }

            table.head { width: 100%; border-collapse: collapse; }
            table.head td { padding-bottom: 10px; border-bottom: 3px solid #c2542d; vertical-align: middle; }
            table.head td.right { text-align: right; color: #52606d; font-size: 11px; }
            table.head img { width: 32px; height: 32px; vertical-align: middle; }
            .brand { font-size: 16px; font-weight: bold; padding-left: 8px; vertical-align: middle; }

            h1 { margin: 24px 0 4px; font-size: 24px; }
            p.legend { margin: 0 0 20px; font-size: 11px; color: #52606d; }

            table.roster { width: 100%; border-collapse: collapse; border: 1px solid #7b8794; }
            table.roster thead { display: table-header-group; }
            table.roster tr { page-break-inside: avoid; }
            table.roster th { padding: 11px 10px; background: #eef0f3; border: 1px solid #9aa5b1; border-bottom: 2px solid #1f2933; text-align: left; }
            table.roster td { padding: 11px 10px; border: 1px solid #9aa5b1; vertical-align: top; }
            table.roster tr.day-start td { border-top: 2px solid #1f2933; }
            th.c-day, td.day { width: 19%; font-weight: bold; }
            th.c-time { width: 28%; }
            th.c-position { width: 23%; }
            td.none { color: #52606d; }
            .next-day { color: #0b5560; font-weight: bold; font-size: 9px; white-space: nowrap; }
            .open { color: #8c1d18; font-weight: bold; white-space: nowrap; }

            div.foot { position: fixed; left: 0; right: 0; bottom: -22mm; }
            table.foot { width: 100%; border-collapse: collapse; }
            table.foot td { padding-top: 8px; border-top: 1px solid #9aa5b1; vertical-align: top; font-size: 9px; color: #52606d; }
            table.foot td.right { width: 28%; text-align: right; }
            .legend-open { color: #8c1d18; font-weight: bold; }
            CSS;
    }
}

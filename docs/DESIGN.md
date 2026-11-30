# Design

How Shift Planner looks. Behaviour lives in SPEC.md, not here.
Approved mockups: `docs/design/` (PNG per screen, numbered as in the table below).
If a mockup and this file disagree, change this file first and log it in DECISIONS.md.

## Mood
Fresh, light, calm. Soft off-white page, white cards, one terracotta accent.
Friendly, but dense information (the roster grid) stays easy to read.

## Users and devices
- Manager: desktop. Roster, employees, swap approval.
- Employee: phone first. My shifts, availability, swaps.
- Light mode only. Build the phone layout first, widen at about 768 px.

## Tokens (CSS variables in `frontend/src/styles/tokens.css`)
| Token | Value | Use |
|---|---|---|
| --color-bg | #FAFAF7 | page background |
| --color-surface | #FFFFFF | cards, dialogs, tables, header |
| --color-column | #F1F2EE | roster day columns |
| --color-border | #E4E7EB | dividers, card outlines |
| --color-border-strong | #7B8794 | input borders (3:1 contrast) |
| --color-text | #1F2933 | body text |
| --color-text-muted | #52606D | labels, hints |
| --color-accent | #C2542D | primary buttons, progress bar, focus ring |
| --color-accent-hover | #A8431F | hover and pressed |
| --color-accent-soft | #FBE9E2 | active nav item, today column, avatar, main position badge |
| --color-accent-ink | #8F3A1A | text on accent-soft |
| --color-success / -bg | #1F6B43 / #E6F4EC | fully staffed, Active, Approved |
| --color-warning / -bg | #7A4F00 / #FFF4D6 | understaffed, waiting for colleague |
| --color-error / -bg | #8C1D18 / #FDECEA | rule violations, Rejected, Cannot work |
| --color-info / -bg | #0B5560 / #E3F4F6 | Would prefer, +1 day, Clara accepted |
| --color-neutral / -bg | #3E4C59 / #EEF0F3 | Draft, Declined, Cancelled, extra positions |

- Font: system UI stack, no web font. Sizes 12, 13, 14, 15, 17, 22, 26, 28 px. Weights 400, 600, 700.
- Spacing: 4, 8, 12, 16, 24, 32 px. Radius: 8 px buttons and inputs, 12 px cards, 16 px dialogs, 999 px badges.
- Content width: at most 1200 px, with 24 px side padding (16 px on a phone). The header uses the same width.
- Shadow: only on dialogs and the phone sheet. Cards use a 1 px border.

## Rules
1. Plain CSS with variables. No UI or CSS library (spec forbids new libraries).
2. Colour is never the only signal. Every status has text ("1 of 2", "Needs 1 more", "Draft").
3. Text contrast at least WCAG AA. Visible focus ring: 2 px accent, 2 px offset.
4. Touch targets at least 44 px high on phone layouts, 40 px on desktop.
5. Keep what exists: `AppLayout`, native `<dialog>`, `ErrorMessage`, `window.confirm`. Restyle, do not replace.
6. One error box. It lists every violation as `CODE: reason`.
7. The header shows the signed-in person's name, not the email.

## Components
- Button: primary (accent fill), secondary (white, grey border), danger (error-coloured text). One height per breakpoint.
- Badge: pill, 24 px high, text always present. Colours from the token pairs above.
- Header (desktop): logo, nav (active item in accent-soft), name, role badge, Log out. Manager nav: Roster, Employees, Swaps, Hours. Employee nav: My shifts, My availability, Swaps, Hours.
- Header (phone): logo and the person's initials. Tapping the initials opens a small panel with name, role and Log out (the phone header has no room for them). A manager keeps the nav in a row under the header, scrolling sideways if needed.
- Tab bar (phone, employees): My shifts, Availability, Swaps, Hours (a fourth tab, so employees reach their hours on a phone). Active tab uses accent-ink and a soft pill behind the icon.
- Shift card (manager): time, "+1 day" for overnight, position, "n of N assigned", names, "Needs n more" or "Fully staffed", Assign button.
- Shift row (employee): date block, time, position, Request swap or a status badge.
- Hours bar (employee): "20 of 20 h" with an 8 px accent progress bar per week.
- Dialog (desktop) and bottom sheet (phone): title, fields, actions at the bottom, errors at the top. One native `<dialog>`; below 768 px CSS pins it to the bottom with a grab handle, from 768 px it is centred.
- Spinner: a 32 px ring (accent on accent-soft) centred where a page's content will appear; an inline version (18 px, label shown beside it) for dialogs and cards. It is invisible for the first 0.2 s so quick loads never flash it, always carries a text label for screen readers (`role="status"`), and turns more slowly with reduced motion. Used instead of the text "Loading…"; busy buttons keep their text ("Saving…").
- Table: 1 px row borders, header in small caps, wraps in a scroll box on small screens.
- Form: label above, helper text below, error text replaces helper text and turns the border red.
- Chips (checkbox pills): "Can also work as"; checked chip uses accent border and accent-soft fill.

## Screens
| # | Screen | Device | States to cover |
|---|---|---|---|
| 1 | Login | both | default, wrong credentials |
| 2 | Roster week view | desktop | draft, published, understaffed, overnight, empty day, today |
| 3 | Employees | desktop | active, inactive row |
| 4 | Add / edit employee | desktop dialog | defaults from contract type, extra positions |
| 5 | Manager swaps | desktop | approval card passing, approval card with violations, all requests table |
| 6 | My shifts | phone | weekly hours bar, swap pending |
| 7 | My availability | phone | Cannot work, Would prefer, weekly and one-off entries |
| 8 | Employee swaps | phone | needs my answer, my requests, withdraw |
| 9 | Add availability | phone sheet | default, end before start error |
| 10 | Hours overview | desktop | month with totals, Published / Draft / Total |
| 11 | Roster PDF (email attachment) | A4 | open position, overnight shift |

Every screen also needs loading, empty and error states.
The PDF (screen 11) is made by dompdf, which has no flexbox or grid and bundles only DejaVu Sans, so it is built from tables and its type is a little smaller than in the picture.
The employee view of the hours overview is not drawn separately: it is screen 10 with one "Published" card and the employee's own row, without the draft and total columns.

## Demo content for mockups
Manager Mara Keller (shift lead). Staff: Anna (barista, kitchen, bar), Ben (service), Clara (kitchen), Max Muller (barista, bar).
Violation examples:
- WEEKLY_CAP: This would bring Clara to 24 of 20 hours
- POSITION_MISMATCH: Shift needs barista, Clara is kitchen

## Workflow
1. Design in Claude Design, export each screen to `docs/design/NN-name.png`.
2. Build with one task from `docs/task.md` per screen group (restyle only, no behaviour change).
3. Claude Code plans, waits for approval, then commits. Compare the result with the PNG before the commit.

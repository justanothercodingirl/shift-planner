// Week and date helpers. Dates are plain 'YYYY-MM-DD' strings and all the maths
// runs in UTC, so a time zone can never move a date to the neighbouring day.

const DAY_MS = 24 * 60 * 60 * 1000

// Turns a YYYY-MM-DD string into a Date at midnight UTC.
function parse(iso) {
  return new Date(`${iso}T00:00:00Z`)
}

// Turns a Date into a YYYY-MM-DD string in UTC.
function format(date) {
  return date.toISOString().slice(0, 10)
}

// The ISO date that is the given number of days later (or earlier when negative).
export function addDays(iso, days) {
  return format(new Date(parse(iso).getTime() + days * DAY_MS))
}

// The Monday of the week that contains the given date.
export function mondayOf(iso) {
  const daysSinceMonday = (parse(iso).getUTCDay() + 6) % 7
  return addDays(iso, -daysSinceMonday)
}

// Today's date in the browser's own time zone, as 'YYYY-MM-DD'.
export function todayIso() {
  const now = new Date()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')
  return `${now.getFullYear()}-${month}-${day}`
}

// The seven dates of the week, Monday first.
export function weekDays(mondayIso) {
  return Array.from({ length: 7 }, (_, index) => addDays(mondayIso, index))
}

// Formats an ISO date in en-GB, in UTC, with the given Intl options.
function label(iso, options) {
  return parse(iso).toLocaleDateString('en-GB', { ...options, timeZone: 'UTC' })
}

// "Mon 23 Nov"
export function formatDay(iso) {
  return label(iso, { weekday: 'short', day: 'numeric', month: 'short' })
}

// "Mon" and "23": the two parts of a day heading in the week grid.
export function formatWeekday(iso) {
  return label(iso, { weekday: 'short' })
}

// Just the day of the month, such as "23".
export function formatDayNumber(iso) {
  return label(iso, { day: 'numeric' })
}

// "23 – 29 Nov 2026", or "30 Nov – 6 Dec 2026" when the week spans two months.
// { year: false } leaves the year out: "23 – 29 Nov".
export function formatWeek(mondayIso, { year = true } = {}) {
  const sunday = addDays(mondayIso, 6)
  const sameMonth = mondayIso.slice(0, 7) === sunday.slice(0, 7)
  const from = label(
    mondayIso,
    sameMonth ? { day: 'numeric' } : { day: 'numeric', month: 'short' },
  )
  const to = label(sunday, {
    day: 'numeric',
    month: 'short',
    ...(year ? { year: 'numeric' } : {}),
  })
  return `${from} – ${to}`
}

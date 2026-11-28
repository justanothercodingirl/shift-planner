// Month helpers. A month is a plain 'YYYY-MM' string, like the API uses, so a
// time zone can never move a date into the neighbouring month.

// The current month in the browser's own time zone.
export function currentMonth() {
  const now = new Date()
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`
}

// '2026-12' plus 1 is '2027-01'; minus 1 is '2026-11'.
export function addMonths(month, count) {
  const [year, number] = month.split('-').map(Number)
  const index = year * 12 + (number - 1) + count
  return `${Math.floor(index / 12)}-${String((index % 12) + 1).padStart(2, '0')}`
}

// '2026-12' becomes "December 2026".
export function formatMonth(month) {
  return new Date(`${month}-01T00:00:00Z`).toLocaleDateString('en-GB', {
    month: 'long',
    year: 'numeric',
    timeZone: 'UTC',
  })
}

// 6 becomes "6", 12.5 becomes "12.5", 0.17 stays "0.17"; nothing becomes a dash.
export function formatHours(hours) {
  return hours === null || hours === undefined
    ? '–'
    : String(Number(hours.toFixed(2)))
}

// The sum of one hours column over all rows of the overview, for example
// sumHours(rows, 'publishedHours'). A missing value (an employee has no draft
// column) counts as 0.
export function sumHours(rows, key) {
  return rows.reduce((total, row) => total + (row[key] ?? 0), 0)
}

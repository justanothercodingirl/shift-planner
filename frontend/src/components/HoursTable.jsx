import { CONTRACT_TYPES, labelOf } from '../constants/options.js'
import { formatHours } from '../utils/months.js'

// The planned hours of one month, one row per employee. showDraft is true for the
// manager, who sees published and draft hours apart; an employee only sees published.
export default function HoursTable({ rows, showDraft }) {
  if (rows.length === 0) {
    return <p className="muted">There is nothing to show for this month.</p>
  }

  const sum = (key) => rows.reduce((total, row) => total + (row[key] ?? 0), 0)

  return (
    <table className="data-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Contract</th>
          <th>Max per week</th>
          <th>Published</th>
          {showDraft && <th>Draft</th>}
          {showDraft && <th>Total</th>}
        </tr>
      </thead>
      <tbody>
        {rows.map((row) => (
          <tr key={row.employeeId}>
            <td>{row.name}</td>
            <td>{labelOf(CONTRACT_TYPES, row.contractType)}</td>
            <td>{row.maxWeeklyHours} h</td>
            <td>{formatHours(row.publishedHours)} h</td>
            {showDraft && <td>{formatHours(row.draftHours)} h</td>}
            {showDraft && <td>{formatHours(row.totalHours)} h</td>}
          </tr>
        ))}
      </tbody>
      {showDraft && (
        <tfoot>
          <tr>
            <th colSpan={3}>Everyone</th>
            <th>{formatHours(sum('publishedHours'))} h</th>
            <th>{formatHours(sum('draftHours'))} h</th>
            <th>{formatHours(sum('totalHours'))} h</th>
          </tr>
        </tfoot>
      )}
    </table>
  )
}

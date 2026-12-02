import { CONTRACT_TYPES, labelOf } from '../constants/options.js'
import { sumHours } from '../utils/hours.js'
import { formatHours } from '../utils/months.js'
import Avatar from './Avatar.jsx'

// Writes a number of hours as "N h".
const hours = (value) => `${formatHours(value)} h`

// The planned hours of one month, one row per employee. showDraft is true for the
// manager, who sees published and draft hours apart plus a total and an
// "Everyone" row; an employee only sees published. On a phone every row becomes
// a card (the data-label is the field name) and the "Everyone" row is left out,
// because the summary cards above already show it.
export default function HoursTable({ rows, showDraft }) {
  if (rows.length === 0) {
    return <p className="muted">There is nothing to show for this month.</p>
  }

  return (
    <table className="data-table data-table-stack hours-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Contract</th>
          <th className="number">Max per week</th>
          <th className="number">Published</th>
          {showDraft && <th className="number">Draft</th>}
          {showDraft && <th className="number">Total</th>}
        </tr>
      </thead>
      <tbody>
        {rows.map((row) => (
          <tr key={row.employeeId}>
            <td className="name-cell">
              <span className="person-cell">
                <Avatar name={row.name} />
                {row.name}
              </span>
            </td>
            <td data-label="Contract">
              {labelOf(CONTRACT_TYPES, row.contractType)}
            </td>
            <td className="number" data-label="Max per week">
              {row.maxWeeklyHours} h
            </td>
            <td className="number" data-label="Published">
              {hours(row.publishedHours)}
            </td>
            {showDraft && (
              <td className="number" data-label="Draft">
                {hours(row.draftHours)}
              </td>
            )}
            {showDraft && (
              <td className="number total" data-label="Total">
                {hours(row.totalHours)}
              </td>
            )}
          </tr>
        ))}
      </tbody>
      {showDraft && (
        <tfoot>
          <tr>
            <th colSpan={3}>Everyone</th>
            <th className="number">
              {hours(sumHours(rows, 'publishedHours'))}
            </th>
            <th className="number">{hours(sumHours(rows, 'draftHours'))}</th>
            <th className="number">{hours(sumHours(rows, 'totalHours'))}</th>
          </tr>
        </tfoot>
      )}
    </table>
  )
}

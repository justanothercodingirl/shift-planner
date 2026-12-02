import { sumHours } from '../utils/hours.js'
import { formatHours } from '../utils/months.js'
import StatCard from './StatCard.jsx'

// Writes a number of hours as "N h".
const hours = (total) => `${formatHours(total)} h`

// The month in three numbers. The manager sees published, draft and the total
// planned; an employee only sees their own published hours.
export default function HoursSummary({ rows, showDraft }) {
  if (rows.length === 0) return null

  return (
    <div className={showDraft ? 'hours-summary' : 'hours-summary single'}>
      <StatCard
        label="Published"
        value={hours(sumHours(rows, 'publishedHours'))}
      />
      {showDraft && (
        <>
          <StatCard label="Draft" value={hours(sumHours(rows, 'draftHours'))} />
          <StatCard
            label="Total planned"
            value={hours(sumHours(rows, 'totalHours'))}
            highlighted
          />
        </>
      )}
    </div>
  )
}

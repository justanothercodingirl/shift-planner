import { formatHours } from '../utils/months.js'
import { formatWeek } from '../utils/weeks.js'

// A week's heading with the planned hours against the contract maximum, as
// words ("14 of 20 h") and a bar. The numbers always say it; the bar only shows it.
// minutes is the whole week, past shifts included; maxHours is the contract maximum.
export default function WeekHours({ weekStart, minutes, maxHours }) {
  const hours = minutes / 60
  const share = Math.min(100, (minutes / (maxHours * 60)) * 100)

  return (
    <div className="week-hours">
      <h2>{formatWeek(weekStart, { year: false })}</h2>
      <span className="muted">
        {formatHours(hours)} of {maxHours} h
      </span>
      <div
        className="hours-bar"
        role="progressbar"
        aria-label="Planned hours this week"
        aria-valuemin={0}
        aria-valuemax={maxHours}
        aria-valuenow={hours}
      >
        <div className="hours-bar-fill" style={{ width: `${share}%` }} />
      </div>
    </div>
  )
}

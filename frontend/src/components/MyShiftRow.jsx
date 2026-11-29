import { isOvernight } from '../utils/shifts.js'
import { describeOpenSwap, positionOf } from '../utils/swaps.js'
import { formatDayNumber, formatWeekday } from '../utils/weeks.js'
import Badge from './Badge.jsx'

// One of the employee's own shifts as a card: the date, the time (overnight
// marked), the position, and either the "Request swap" button or what the open
// swap request is waiting for.
export default function MyShiftRow({ shift, openSwap, onRequestSwap }) {
  return (
    <article className="my-shift">
      <div className="date-block">
        <span className="day-weekday">{formatWeekday(shift.date)}</span>
        <span className="day-number">{formatDayNumber(shift.date)}</span>
      </div>
      <div className="my-shift-main">
        <strong className="my-shift-time">
          {shift.startTime}–{shift.endTime}
        </strong>
        {isOvernight(shift) && <Badge tone="info">+1 day</Badge>}
        <span className="muted">{positionOf(shift)}</span>
      </div>
      <div className="my-shift-action">
        {openSwap ? (
          <Badge tone={openSwap.status === 'accepted' ? 'info' : 'warning'}>
            {describeOpenSwap(openSwap)}
          </Badge>
        ) : (
          <button type="button" onClick={() => onRequestSwap(shift)}>
            Request swap
          </button>
        )}
      </div>
    </article>
  )
}

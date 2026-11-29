import { formatDayNumber, formatWeekday } from '../utils/weeks.js'
import Badge from './Badge.jsx'
import ShiftCard from './ShiftCard.jsx'

// One day of the week: its heading (weekday and date, "Today" marked), the
// shifts of that day and a button to add another.
export default function DayColumn({
  date,
  isToday,
  shifts,
  onAdd,
  onSelect,
  onAssign,
}) {
  return (
    <section className={isToday ? 'day-column today' : 'day-column'}>
      <h3 className="day-heading">
        <span className="day-weekday">{formatWeekday(date)}</span>
        <span className="day-number">{formatDayNumber(date)}</span>
        {isToday && <Badge tone="solid">Today</Badge>}
      </h3>
      {shifts.length === 0 && <p className="muted">No shifts</p>}
      {shifts.map((shift) => (
        <ShiftCard
          key={shift.id}
          shift={shift}
          onSelect={onSelect}
          onAssign={onAssign}
        />
      ))}
      <button type="button" className="add-shift" onClick={() => onAdd(date)}>
        + Add shift
      </button>
    </section>
  )
}

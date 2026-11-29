import { todayIso, weekDays } from '../utils/weeks.js'
import DayColumn from './DayColumn.jsx'

// Seven day columns, Monday first. The shifts arrive already sorted by the API.
// On a narrow screen the grid scrolls sideways instead of squeezing the cards.
export default function WeekGrid({
  weekStart,
  shifts,
  onAdd,
  onSelect,
  onAssign,
}) {
  const today = todayIso()

  return (
    <div className="week-scroll">
      <div className="week-grid">
        {weekDays(weekStart).map((date) => (
          <DayColumn
            key={date}
            date={date}
            isToday={date === today}
            shifts={shifts.filter((shift) => shift.date === date)}
            onAdd={onAdd}
            onSelect={onSelect}
            onAssign={onAssign}
          />
        ))}
      </div>
    </div>
  )
}

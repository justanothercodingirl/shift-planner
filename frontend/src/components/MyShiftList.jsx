import { groupByWeek } from '../utils/shifts.js'
import { openSwapFor } from '../utils/swaps.js'
import MyShiftRow from './MyShiftRow.jsx'
import WeekHours from './WeekHours.jsx'

// The employee's upcoming shifts, one group per roster week with its hours bar.
// swapRequests are the employee's swap requests, so a shift with an open one
// shows its status. Every shift carries the hours of its whole week, so the
// first one of a group speaks for the group.
export default function MyShiftList({
  shifts,
  swapRequests,
  employeeId,
  onRequestSwap,
}) {
  if (shifts.length === 0) {
    return (
      <p className="muted">
        You have no upcoming shifts. Shifts appear here once the manager has
        published a roster.
      </p>
    )
  }

  return groupByWeek(shifts).map((week) => (
    <section key={week.weekStart} className="my-week">
      <WeekHours
        weekStart={week.weekStart}
        minutes={week.shifts[0].weekMinutes}
        maxHours={week.shifts[0].maxWeeklyHours}
      />
      <div className="my-shift-list">
        {week.shifts.map((shift) => (
          <MyShiftRow
            key={shift.id}
            shift={shift}
            openSwap={openSwapFor(swapRequests, shift.id, employeeId)}
            onRequestSwap={onRequestSwap}
          />
        ))}
      </div>
    </section>
  ))
}

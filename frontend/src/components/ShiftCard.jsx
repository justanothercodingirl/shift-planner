import { labelOf, POSITIONS } from '../constants/options.js'
import { isOvernight, missingPeople } from '../utils/shifts.js'
import Badge from './Badge.jsx'

// One shift in the week grid. Clicking its time and position opens it for
// editing; the Assign button opens the assign dialog. The staffing is written
// out ("1 of 2 assigned", "Needs 1 more"), the colour only repeats it.
export default function ShiftCard({ shift, onSelect, onAssign }) {
  const names = shift.assignments.map((a) => a.employeeName).join(', ')
  const missing = missingPeople(shift)

  return (
    <div className="shift-card">
      <button
        type="button"
        className="shift-card-edit"
        onClick={() => onSelect(shift)}
      >
        <strong className="shift-time">
          {shift.startTime}–{shift.endTime}
        </strong>
        {isOvernight(shift) && <Badge tone="info">+1 day</Badge>}
        <span>{labelOf(POSITIONS, shift.requiredPosition)}</span>
      </button>
      <Badge tone={missing === 0 ? 'success' : 'warning'}>
        {shift.assignments.length} of {shift.headcount} assigned
      </Badge>
      <span className={names ? 'assigned-names' : 'assigned-names muted'}>
        {names || 'Nobody yet'}
      </span>
      <span className="muted shift-status">
        {missing === 0 ? 'Fully staffed' : `Needs ${missing} more`}
      </span>
      <button
        type="button"
        className="assign-button"
        onClick={() => onAssign(shift)}
      >
        Assign
      </button>
    </div>
  )
}

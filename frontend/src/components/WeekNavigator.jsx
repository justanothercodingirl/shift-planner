import { formatWeek } from '../utils/weeks.js'
import Icon from './icons/Icon.jsx'

// Previous / next week and a shortcut back to this week. trailing is an
// optional short text on the right, such as "8 shifts planned".
export default function WeekNavigator({
  weekStart,
  onPrevious,
  onNext,
  onToday,
  trailing,
}) {
  return (
    <div className="week-navigator">
      <button type="button" onClick={onPrevious}>
        <Icon name="chevronLeft" size={18} />
        Previous
      </button>
      <strong>{formatWeek(weekStart)}</strong>
      <button type="button" onClick={onNext}>
        Next
        <Icon name="chevronRight" size={18} />
      </button>
      <button type="button" className="button-soft" onClick={onToday}>
        This week
      </button>
      {trailing && <span className="week-summary muted">{trailing}</span>}
    </div>
  )
}

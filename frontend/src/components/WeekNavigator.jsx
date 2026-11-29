import { formatWeek } from '../utils/weeks.js'
import PeriodNavigator from './PeriodNavigator.jsx'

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
    <PeriodNavigator
      label={formatWeek(weekStart)}
      currentLabel="This week"
      onPrevious={onPrevious}
      onNext={onNext}
      onCurrent={onToday}
      trailing={trailing}
    />
  )
}

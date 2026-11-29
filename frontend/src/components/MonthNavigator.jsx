import { formatMonth } from '../utils/months.js'
import PeriodNavigator from './PeriodNavigator.jsx'

// Previous / next month and a shortcut back to this month.
export default function MonthNavigator({
  month,
  onPrevious,
  onNext,
  onThisMonth,
}) {
  return (
    <PeriodNavigator
      label={formatMonth(month)}
      currentLabel="This month"
      onPrevious={onPrevious}
      onNext={onNext}
      onCurrent={onThisMonth}
    />
  )
}

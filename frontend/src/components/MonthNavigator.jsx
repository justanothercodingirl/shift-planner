import { formatMonth } from '../utils/months.js'

export default function MonthNavigator({
  month,
  onPrevious,
  onNext,
  onThisMonth,
}) {
  return (
    <div className="week-navigator">
      <button type="button" onClick={onPrevious}>
        ← Previous
      </button>
      <strong>{formatMonth(month)}</strong>
      <button type="button" onClick={onNext}>
        Next →
      </button>
      <button type="button" onClick={onThisMonth}>
        This month
      </button>
    </div>
  )
}

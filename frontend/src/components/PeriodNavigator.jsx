import Icon from './icons/Icon.jsx'

// Previous / next period (a week or a month) with its name between them and a
// soft shortcut back to the current one. trailing is an optional short text on
// the right, such as "8 shifts planned".
export default function PeriodNavigator({
  label,
  currentLabel,
  onPrevious,
  onNext,
  onCurrent,
  trailing,
}) {
  return (
    <div className="period-navigator">
      <button type="button" onClick={onPrevious}>
        <Icon name="chevronLeft" size={18} />
        Previous
      </button>
      <strong>{label}</strong>
      <button type="button" onClick={onNext}>
        Next
        <Icon name="chevronRight" size={18} />
      </button>
      <button type="button" className="button-soft" onClick={onCurrent}>
        {currentLabel}
      </button>
      {trailing && <span className="period-summary muted">{trailing}</span>}
    </div>
  )
}

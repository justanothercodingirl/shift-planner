import { useId } from 'react'
import { WEEKDAYS } from '../constants/options.js'

// The seven weekdays as pills (Mon to Sun), one of them chosen. value is the
// weekday's API name, such as 'monday'.
export default function WeekdayPicker({ value, onChange }) {
  const name = useId()

  return (
    <fieldset className="choice-group">
      <legend>Weekday</legend>
      <div className="weekday-pills">
        {WEEKDAYS.map((weekday) => (
          <label key={weekday.value} className="weekday-pill">
            <input
              type="radio"
              className="visually-hidden"
              name={name}
              value={weekday.value}
              checked={weekday.value === value}
              onChange={() => onChange(weekday.value)}
              aria-label={weekday.label}
            />
            <span aria-hidden="true">{weekday.label.slice(0, 3)}</span>
          </label>
        ))}
      </div>
    </fieldset>
  )
}

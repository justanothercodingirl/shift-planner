import { useId } from 'react'

// Exclusive choices as cards: a title and one line of explanation each, with the
// chosen card outlined. options are { value, label, description }.
export default function RadioCards({ label, options, value, onChange }) {
  const name = useId()

  return (
    <fieldset className="choice-group">
      <legend>{label}</legend>
      {options.map((option) => (
        <label key={option.value} className="radio-card">
          <input
            type="radio"
            name={name}
            value={option.value}
            checked={option.value === value}
            onChange={() => onChange(option.value)}
          />
          <span className="radio-card-text">
            <strong>{option.label}</strong>
            <span className="muted">{option.description}</span>
          </span>
        </label>
      ))}
    </fieldset>
  )
}

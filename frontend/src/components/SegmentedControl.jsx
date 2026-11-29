import { useId } from 'react'

// Two or three exclusive choices side by side, the chosen one raised (for
// example "Every week | One day only"). Real radio buttons underneath, so the
// arrow keys and screen readers work as usual.
export default function SegmentedControl({ label, options, value, onChange }) {
  const name = useId()

  return (
    <fieldset className="choice-group">
      <legend>{label}</legend>
      <div className="segmented">
        {options.map((option) => (
          <label key={option.value} className="segment">
            <input
              type="radio"
              className="visually-hidden"
              name={name}
              value={option.value}
              checked={option.value === value}
              onChange={() => onChange(option.value)}
            />
            {option.label}
          </label>
        ))}
      </div>
    </fieldset>
  )
}

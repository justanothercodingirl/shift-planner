import { POSITIONS } from '../constants/options.js'

// "Can also work as": one chip with a checkbox per position except the main one
// (an employee's main position is chosen in the dropdown above). selected is the
// list of ticked position values; onToggle(value) flips one of them.
export default function PositionCheckboxes({
  mainPosition,
  selected,
  onToggle,
}) {
  return (
    <fieldset className="choice-group">
      <legend>Can also work as</legend>
      <div className="choice-chips">
        {POSITIONS.filter((position) => position.value !== mainPosition).map(
          (position) => (
            <label key={position.value} className="choice-chip">
              <input
                type="checkbox"
                checked={selected.includes(position.value)}
                onChange={() => onToggle(position.value)}
              />
              {position.label}
            </label>
          ),
        )}
      </div>
      <p className="field-hint">
        The manager still chooses which shifts to assign.
      </p>
    </fieldset>
  )
}

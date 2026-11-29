import { AVAILABILITY_TYPES, labelOf } from '../constants/options.js'
import { describeDay } from '../utils/availability.js'
import Badge from './Badge.jsx'
import Icon from './icons/Icon.jsx'

// One availability entry as a card: when it applies, the times and whether it
// is a "Cannot work" window or a "Would prefer" one, with edit and delete
// buttons (icons, so each has a label for screen readers).
export default function AvailabilityRow({ entry, onEdit, onDelete }) {
  const day = describeDay(entry)

  return (
    <article className="availability-card">
      <div className="availability-main">
        <h3>{day}</h3>
        <div className="availability-when">
          <span>
            {entry.startTime} to {entry.endTime}
          </span>
          <Badge tone={entry.type === 'preferred' ? 'info' : 'error'}>
            {labelOf(AVAILABILITY_TYPES, entry.type)}
          </Badge>
        </div>
      </div>
      <div className="availability-actions">
        <button
          type="button"
          className="icon-button"
          aria-label={`Edit ${day}`}
          onClick={() => onEdit(entry)}
        >
          <Icon name="pencil" size={20} />
        </button>
        <button
          type="button"
          className="icon-button button-danger"
          aria-label={`Delete ${day}`}
          onClick={() => onDelete(entry)}
        >
          <Icon name="trash" size={20} />
        </button>
      </div>
    </article>
  )
}

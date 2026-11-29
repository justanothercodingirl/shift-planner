import AvailabilityRow from './AvailabilityRow.jsx'

// The entries as a column of cards, or a sentence when there are none.
export default function AvailabilityList({ entries, onEdit, onDelete }) {
  if (entries.length === 0) {
    return (
      <p className="muted">
        Nothing entered yet: you count as available for every shift.
      </p>
    )
  }

  return (
    <div className="availability-list">
      {entries.map((entry) => (
        <AvailabilityRow
          key={entry.id}
          entry={entry}
          onEdit={onEdit}
          onDelete={onDelete}
        />
      ))}
    </div>
  )
}

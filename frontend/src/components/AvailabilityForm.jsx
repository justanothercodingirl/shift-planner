import { useState } from 'react'
import { AVAILABILITY_TYPES, REPEATS } from '../constants/options.js'
import useAvailabilityForm from '../hooks/useAvailabilityForm.js'
import ErrorMessage from './ErrorMessage.jsx'
import RadioCards from './RadioCards.jsx'
import SegmentedControl from './SegmentedControl.jsx'
import TextField from './TextField.jsx'
import WeekdayPicker from './WeekdayPicker.jsx'

// Adds an availability entry (entry = null) or edits one. onSubmit(payload)
// resolves to true when the server accepted it; error is the server's last
// refusal. A refusal about the times is shown under the "To" field, any other
// at the top of the form.
export default function AvailabilityForm({ entry, error, onSubmit, onCancel }) {
  const form = useAvailabilityForm(entry)
  const [saving, setSaving] = useState(false)
  const timesError =
    error?.code === 'AVAILABILITY_TIMES_INVALID' ? error.message : null

  // Stops the page reload and submits the form values while showing the saving state.
  async function handleSubmit(event) {
    event.preventDefault()
    setSaving(true)
    try {
      await onSubmit(form.payload())
    } finally {
      setSaving(false)
    }
  }

  return (
    <form className="availability-form" onSubmit={handleSubmit}>
      <h2>{entry ? 'Edit availability' : 'Add availability'}</h2>
      <ErrorMessage error={timesError ? null : error} />
      <SegmentedControl
        label="Repeats"
        options={REPEATS}
        value={form.values.repeats}
        onChange={form.setField('repeats')}
      />
      {form.values.repeats === 'weekly' ? (
        <WeekdayPicker
          value={form.values.weekday}
          onChange={form.setField('weekday')}
        />
      ) : (
        <TextField
          label="Date"
          type="date"
          value={form.values.date}
          onChange={form.setField('date')}
        />
      )}
      <div className="form-row">
        <TextField
          label="From"
          type="time"
          value={form.values.startTime}
          onChange={form.setField('startTime')}
        />
        <TextField
          label="To"
          type="time"
          value={form.values.endTime}
          onChange={form.setField('endTime')}
          error={timesError}
        />
      </div>
      {!timesError && (
        <p className="field-hint">
          A whole day is 00:00 to 23:59. The end must be later than the start.
        </p>
      )}
      <RadioCards
        label="This means you"
        options={AVAILABILITY_TYPES}
        value={form.values.type}
        onChange={form.setField('type')}
      />
      <div className="form-actions form-actions-stack">
        <button type="button" onClick={onCancel} disabled={saving}>
          Cancel
        </button>
        <button type="submit" className="button-primary" disabled={saving}>
          {saving ? 'Saving…' : 'Save'}
        </button>
      </div>
    </form>
  )
}

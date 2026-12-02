import { useState } from 'react'
import { CONTRACT_TYPES, POSITIONS } from '../constants/options.js'
import useEmployeeForm from '../hooks/useEmployeeForm.js'
import ErrorMessage from './ErrorMessage.jsx'
import PositionCheckboxes from './PositionCheckboxes.jsx'
import SelectField from './SelectField.jsx'
import TextField from './TextField.jsx'

// Adds an employee (employee = null) or edits one. onSubmit(payload) resolves
// to true when the server accepted it; error is the server's last refusal.
export default function EmployeeForm({ employee, error, onSubmit, onCancel }) {
  const form = useEmployeeForm(employee)
  const [saving, setSaving] = useState(false)
  const contract = CONTRACT_TYPES.find(
    (type) => type.value === form.values.contractType,
  )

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
    <form className="employee-form" onSubmit={handleSubmit}>
      <div>
        <h2>{form.editing ? `Edit ${employee.name}` : 'Add employee'}</h2>
        <p className="muted">
          {form.editing
            ? employee.email
            : 'They will sign in with this email and the password you set.'}
        </p>
      </div>
      <ErrorMessage error={error} />
      <div className="form-row form-row-stack">
        <TextField
          label="Name"
          value={form.values.name}
          onChange={form.setField('name')}
          maxLength={100}
        />
        {!form.editing && (
          <TextField
            label="Email"
            type="email"
            value={form.values.email}
            onChange={form.setField('email')}
            maxLength={180}
          />
        )}
      </div>
      {!form.editing && (
        <TextField
          label="Initial password"
          type="password"
          value={form.values.password}
          onChange={form.setField('password')}
          hint="8 or more characters."
          minLength={8}
          maxLength={72}
          autoComplete="new-password"
        />
      )}
      <div className="form-row">
        <SelectField
          label="Main position"
          options={POSITIONS}
          value={form.values.position}
          onChange={form.setField('position')}
        />
        <SelectField
          label="Contract type"
          options={CONTRACT_TYPES}
          value={form.values.contractType}
          onChange={form.setContractType}
        />
      </div>
      <PositionCheckboxes
        mainPosition={form.values.position}
        selected={form.values.additionalPositions}
        onToggle={form.toggleAdditionalPosition}
      />
      <div className="form-row">
        <TextField
          label="Max weekly hours"
          type="number"
          min={1}
          value={form.values.maxWeeklyHours}
          onChange={form.setHours}
          hint={`Suggested ${contract.suggestedHours} h for ${contract.label.toLowerCase()}. Change it to match the contract.`}
        />
      </div>
      <div className="form-actions">
        <button type="button" onClick={onCancel} disabled={saving}>
          Cancel
        </button>
        <button type="submit" className="button-primary" disabled={saving}>
          {saving ? 'Saving…' : 'Save employee'}
        </button>
      </div>
    </form>
  )
}

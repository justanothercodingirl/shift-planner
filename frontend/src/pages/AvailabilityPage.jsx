import { useState } from 'react'
import AvailabilityDialog from '../components/AvailabilityDialog.jsx'
import AvailabilityList from '../components/AvailabilityList.jsx'
import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import PageHeader from '../components/PageHeader.jsx'
import useAuth from '../hooks/useAuth.js'
import useAvailability from '../hooks/useAvailability.js'

const NEW = 'new'

// Employees enter the times they cannot work (or would prefer to). They count
// as available by default, so only the exceptions are listed.
export default function AvailabilityPage() {
  const { user } = useAuth()
  const employeeId = user?.employeeId ?? null
  const { entries, loading, error, clearError, create, update, remove } =
    useAvailability(employeeId)
  // null = dialog closed, NEW = adding, otherwise the entry being edited
  const [editing, setEditing] = useState(null)

  // Clears errors and opens the dialog for a new or an existing entry.
  function open(target) {
    clearError()
    setEditing(target)
  }

  // Clears errors and closes the dialog.
  function close() {
    clearError()
    setEditing(null)
  }

  // Creates or updates the entry and closes the dialog when it was saved.
  async function handleSubmit(payload) {
    const saved =
      editing === NEW
        ? await create(payload)
        : await update(editing.id, payload)
    if (saved) setEditing(null)
    return saved
  }

  // Asks for confirmation, then deletes the entry.
  function handleDelete(entry) {
    if (window.confirm('Delete this entry?')) remove(entry.id)
  }

  if (employeeId === null) {
    return (
      <main className="page">
        <h1>My availability</h1>
        <p>This login has no employee profile, so there is nothing to edit.</p>
      </main>
    )
  }

  return (
    <main className="page page-wide availability">
      <PageHeader title="My availability">
        <button
          type="button"
          className="button-primary"
          onClick={() => open(NEW)}
        >
          + Add
        </button>
      </PageHeader>
      <p className="muted">
        You are available by default. Add only the times you cannot work or
        would prefer.
      </p>
      {editing === null && <ErrorMessage error={error} />}
      {loading ? (
        <Spinner label="Loading availability" />
      ) : (
        <AvailabilityList
          entries={entries}
          onEdit={open}
          onDelete={handleDelete}
        />
      )}
      <AvailabilityDialog
        open={editing !== null}
        entry={editing === NEW ? null : editing}
        error={error}
        onSubmit={handleSubmit}
        onClose={close}
      />
    </main>
  )
}

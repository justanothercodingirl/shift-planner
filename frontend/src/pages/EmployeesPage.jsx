import { useState } from 'react'
import EmployeeDialog from '../components/EmployeeDialog.jsx'
import EmployeeList from '../components/EmployeeList.jsx'
import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import PageHeader from '../components/PageHeader.jsx'
import useEmployees from '../hooks/useEmployees.js'
import { describeEmployeeCounts } from '../utils/employees.js'

const NEW = 'new'

// Manager page: the employee list with add, edit and deactivate.
export default function EmployeesPage() {
  const { employees, loading, error, clearError, create, update, deactivate } =
    useEmployees()
  // null = dialog closed, NEW = adding, otherwise the employee being edited
  const [editing, setEditing] = useState(null)

  // Clears errors and opens the dialog for a new or an existing employee.
  function open(target) {
    clearError()
    setEditing(target)
  }

  // Clears errors and closes the dialog.
  function close() {
    clearError()
    setEditing(null)
  }

  // Creates or updates the employee and closes the dialog when it was saved.
  async function handleSubmit(payload) {
    const saved =
      editing === NEW
        ? await create(payload)
        : await update(editing.id, payload)
    if (saved) setEditing(null)
    return saved
  }

  // Asks the manager to confirm, then deactivates the employee.
  function handleDeactivate(employee) {
    const message = `Deactivate ${employee.name}? They stay in past rosters but cannot be assigned to new shifts.`
    if (window.confirm(message)) deactivate(employee.id)
  }

  return (
    <main className="page page-wide">
      <PageHeader
        title="Employees"
        subtitle={loading ? null : describeEmployeeCounts(employees)}
      >
        <button type="button" onClick={() => open(NEW)}>
          + Add employee
        </button>
      </PageHeader>
      {editing === null && <ErrorMessage error={error} />}
      {loading ? (
        <Spinner label="Loading employees" />
      ) : (
        <EmployeeList
          employees={employees}
          onEdit={open}
          onDeactivate={handleDeactivate}
        />
      )}
      <EmployeeDialog
        open={editing !== null}
        employee={editing === NEW ? null : editing}
        error={error}
        onSubmit={handleSubmit}
        onClose={close}
      />
    </main>
  )
}

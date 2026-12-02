import { useState } from 'react'
import AssignDialog from '../components/AssignDialog.jsx'
import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import MissingRoster from '../components/MissingRoster.jsx'
import PublishWarnings from '../components/PublishWarnings.jsx'
import RosterHeader from '../components/RosterHeader.jsx'
import ShiftDialog from '../components/ShiftDialog.jsx'
import WeekGrid from '../components/WeekGrid.jsx'
import WeekNavigator from '../components/WeekNavigator.jsx'
import useAssignment from '../hooks/useAssignment.js'
import useEmployees from '../hooks/useEmployees.js'
import usePublishRoster from '../hooks/usePublishRoster.js'
import useRoster from '../hooks/useRoster.js'
import useShiftActions from '../hooks/useShiftActions.js'
import useShiftDialog from '../hooks/useShiftDialog.js'
import { countUnderstaffed, describeShiftCount } from '../utils/shifts.js'
import { addDays, mondayOf, todayIso } from '../utils/weeks.js'

// Manager page: week navigation, the week grid, the shift and assign dialogs, and publishing.
export default function RosterPage() {
  const [weekStart, setWeekStart] = useState(() => mondayOf(todayIso()))
  const { status, roster, error, creating, createRoster, reload } =
    useRoster(weekStart)
  const shiftDialog = useShiftDialog()
  const actions = useShiftActions(roster?.id, reload)
  const { employees } = useEmployees()
  const assignment = useAssignment(roster?.shifts ?? [], reload)
  const publishing = usePublishRoster(roster?.id, reload)

  // Clears errors and opens the shift dialog to add a shift on this date.
  function handleAdd(date) {
    actions.clearError()
    shiftDialog.openAdd(date)
  }

  // Clears errors and opens the shift dialog to edit this shift.
  function handleSelect(shift) {
    actions.clearError()
    shiftDialog.openEdit(shift)
  }

  // Saves the shift and closes the dialog when it worked.
  async function handleSave(payload) {
    if (await actions.save(shiftDialog.dialog.shift, payload)) {
      shiftDialog.close()
    }
  }

  // Deletes the open shift and closes the dialog when it worked.
  async function handleDelete() {
    if (await actions.remove(shiftDialog.dialog.shift)) shiftDialog.close()
  }

  return (
    <main className="page page-roster">
      <RosterHeader
        roster={roster}
        understaffed={countUnderstaffed(roster?.shifts ?? [])}
        onPublish={publishing.publish}
        publishing={publishing.busy}
      />
      <ErrorMessage error={publishing.error} />
      <PublishWarnings
        warnings={publishing.warnings}
        onDismiss={publishing.dismissWarnings}
      />
      <WeekNavigator
        weekStart={weekStart}
        onPrevious={() => setWeekStart(addDays(weekStart, -7))}
        onNext={() => setWeekStart(addDays(weekStart, 7))}
        onToday={() => setWeekStart(mondayOf(todayIso()))}
        trailing={roster && describeShiftCount(roster.shifts.length)}
      />
      <ErrorMessage error={error} />
      {status === 'loading' && <Spinner label="Loading the roster" />}
      {status === 'missing' && (
        <MissingRoster
          weekStart={weekStart}
          onCreate={createRoster}
          creating={creating}
        />
      )}
      {status === 'ready' && (
        <WeekGrid
          weekStart={weekStart}
          shifts={roster.shifts}
          onAdd={handleAdd}
          onSelect={handleSelect}
          onAssign={assignment.open}
        />
      )}
      <ShiftDialog
        dialog={shiftDialog.dialog}
        weekStart={weekStart}
        error={actions.error}
        onSave={handleSave}
        onDelete={handleDelete}
        onClose={shiftDialog.close}
      />
      <AssignDialog
        shift={assignment.shift}
        employees={employees}
        error={assignment.error}
        onAssign={assignment.assign}
        onRemove={assignment.remove}
        onClose={assignment.close}
      />
    </main>
  )
}

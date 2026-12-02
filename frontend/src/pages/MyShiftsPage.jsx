import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import MyShiftList from '../components/MyShiftList.jsx'
import SwapRequestDialog from '../components/SwapRequestDialog.jsx'
import useAuth from '../hooks/useAuth.js'
import useMyShifts from '../hooks/useMyShifts.js'
import useSwapActions from '../hooks/useSwapActions.js'
import useSwapCandidates from '../hooks/useSwapCandidates.js'
import useSwapDialog from '../hooks/useSwapDialog.js'
import useSwapRequests from '../hooks/useSwapRequests.js'

// The employee's own upcoming shifts from published rosters, each with a way to
// ask a colleague to take it over.
export default function MyShiftsPage() {
  const { user } = useAuth()
  const { shifts, loading, error } = useMyShifts()
  const swaps = useSwapRequests()
  const actions = useSwapActions(swaps.reload)
  const dialog = useSwapDialog(shifts)
  const candidates = useSwapCandidates(dialog.shift?.id ?? null, dialog.openKey)

  // Clears the previous error and opens the swap dialog for this shift.
  function handleRequestSwap(shift) {
    actions.clearError()
    dialog.open(shift)
  }

  // Sends the swap request and closes the dialog when it worked.
  async function handleSend(colleagueId) {
    if (await actions.request(dialog.shift.id, colleagueId)) dialog.close()
  }

  return (
    <main className="page page-wide my-shifts">
      <h1>My shifts</h1>
      <ErrorMessage error={error ?? swaps.error} />
      {loading || swaps.loading ? (
        <Spinner label="Loading your shifts" />
      ) : (
        <MyShiftList
          shifts={shifts}
          swapRequests={swaps.requests}
          employeeId={user?.employeeId}
          onRequestSwap={handleRequestSwap}
        />
      )}
      <SwapRequestDialog
        shift={dialog.shift}
        candidates={candidates.candidates}
        loadingCandidates={candidates.loading}
        candidatesError={candidates.error}
        error={actions.error}
        busy={actions.busy}
        onSend={handleSend}
        onClose={dialog.close}
      />
    </main>
  )
}

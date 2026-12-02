import EmployeeSwapView from '../components/EmployeeSwapView.jsx'
import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import ManagerSwapView from '../components/ManagerSwapView.jsx'
import useAuth from '../hooks/useAuth.js'
import useSwapActions from '../hooks/useSwapActions.js'
import useSwapRequests from '../hooks/useSwapRequests.js'

// Swap requests. Employees answer the ones asked of them and follow the ones they
// made; the manager approves what the colleague accepted, after seeing whether
// the rules pass. Rule violations from the server show on top.
export default function SwapsPage() {
  const { user } = useAuth()
  const swaps = useSwapRequests()
  const actions = useSwapActions(swaps.reload)
  const isManager = user?.role === 'manager'
  const view = {
    requests: swaps.requests,
    viewer: { employeeId: user?.employeeId, isManager },
    busy: actions.busy,
    // Runs the chosen swap action on a request.
    onAction: (action, request) => actions.answer(request.id, action),
  }

  return (
    <main className="page page-wide">
      <h1>Swaps</h1>
      <ErrorMessage error={actions.error ?? swaps.error} />
      {swaps.loading ? (
        <Spinner label="Loading swap requests" />
      ) : isManager ? (
        <ManagerSwapView {...view} version={swaps.version} />
      ) : (
        <EmployeeSwapView {...view} />
      )}
    </main>
  )
}

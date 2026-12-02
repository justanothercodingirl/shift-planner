import useSwapCheck from '../hooks/useSwapCheck.js'
import { describeShift, describeWhen, positionOf } from '../utils/swaps.js'
import Badge from './Badge.jsx'
import RuleCheck from './RuleCheck.jsx'

// A swap the colleague has accepted, waiting for the manager: what is handed
// to whom, whether the rules pass for the colleague, and Reject / Approve.
// version is the reload counter of the list, so the check is read again after
// every change. onAction(action, request) runs the request.
export default function ApprovalCard({ request, version, busy, onAction }) {
  const check = useSwapCheck(request.id, version)
  const { requester, target } = request

  // Asks the manager to confirm the hand-over, then approves.
  function approve() {
    const message = `Hand ${describeShift(request.shift)} over to ${target.name}?`
    if (window.confirm(message)) onAction('approve', request)
  }

  return (
    <article className="swap-card">
      <div className="swap-card-head">
        <div>
          <h3>{describeWhen(request.shift)}</h3>
          <p className="muted">{positionOf(request.shift)}</p>
        </div>
        <Badge tone="info">{target.name} accepted</Badge>
      </div>
      <p>
        <strong>{requester.name}</strong> hands this shift to{' '}
        <strong>{target.name}</strong>
      </p>
      <RuleCheck check={check} colleague={target.name} />
      <div className="swap-actions">
        <button
          type="button"
          disabled={busy}
          onClick={() => onAction('reject', request)}
        >
          Reject
        </button>
        <button
          type="button"
          className="button-primary"
          disabled={busy}
          onClick={approve}
        >
          Approve
        </button>
      </div>
    </article>
  )
}

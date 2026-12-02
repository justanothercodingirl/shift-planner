import {
  ACTION_LABELS,
  actionsFor,
  describeShift,
  describeWhen,
  positionOf,
} from '../utils/swaps.js'
import SwapStatusBadge from './SwapStatusBadge.jsx'

// One swap request: the shift, who asks whom, the status, and the buttons the
// viewer may use (see actionsFor). onAction(action, request) runs the request.
export default function SwapRequestRow({ request, viewer, busy, onAction }) {
  // Asks for confirmation before an approval, then forwards the action.
  function handle(action) {
    if (action === 'approve') {
      const message = `Hand ${describeShift(request.shift)} over to ${request.target.name}?`
      if (!window.confirm(message)) return
    }
    onAction(action, request)
  }

  return (
    <tr>
      <td className="name-cell">
        <strong>{describeWhen(request.shift, ', ')}</strong>
        <span className="muted"> · {positionOf(request.shift)}</span>
      </td>
      <td data-label="Who">
        {request.requester.name} → {request.target.name}
      </td>
      <td data-label="Status">
        <SwapStatusBadge status={request.status} />
      </td>
      <td className="actions">
        {actionsFor(request, viewer).map((action) => (
          <button
            key={action}
            type="button"
            disabled={busy}
            onClick={() => handle(action)}
          >
            {ACTION_LABELS[action]}
          </button>
        ))}
      </td>
    </tr>
  )
}

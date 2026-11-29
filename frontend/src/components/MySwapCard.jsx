import {
  ACTION_LABELS,
  actionsFor,
  describeWhen,
  positionOf,
} from '../utils/swaps.js'
import SwapStatusBadge from './SwapStatusBadge.jsx'

// A swap request the signed-in employee made (or one that was asked of them and
// is already answered): the shift, who hands it to whom, its status, and the
// buttons they may still use (Withdraw while it is open, see actionsFor).
export default function MySwapCard({ request, viewer, busy, onAction }) {
  return (
    <article className="swap-card swap-card-row">
      <div className="swap-card-main">
        <h3>{describeWhen(request.shift)}</h3>
        <p className="muted">
          {positionOf(request.shift)} · {request.requester.name} →{' '}
          {request.target.name}
        </p>
        <SwapStatusBadge status={request.status} />
      </div>
      {actionsFor(request, viewer).map((action) => (
        <button
          key={action}
          type="button"
          disabled={busy}
          onClick={() => onAction(action, request)}
        >
          {ACTION_LABELS[action]}
        </button>
      ))}
    </article>
  )
}

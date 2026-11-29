import { describeWhen, positionOf } from '../utils/swaps.js'
import Badge from './Badge.jsx'

// A colleague asks the signed-in employee to take over a shift: Decline or Accept.
// onAction(action, request) runs the request.
export default function SwapAnswerCard({ request, busy, onAction }) {
  return (
    <article className="swap-card">
      <div className="swap-card-head">
        <div>
          <h3>{describeWhen(request.shift)}</h3>
          <p className="muted">{positionOf(request.shift)}</p>
        </div>
        <Badge tone="warning">Your answer</Badge>
      </div>
      <p>
        <strong>{request.requester.name}</strong> asks you to take this shift.
      </p>
      <div className="swap-actions">
        <button
          type="button"
          disabled={busy}
          onClick={() => onAction('decline', request)}
        >
          Decline
        </button>
        <button
          type="button"
          className="button-primary"
          disabled={busy}
          onClick={() => onAction('accept', request)}
        >
          Accept
        </button>
      </div>
    </article>
  )
}

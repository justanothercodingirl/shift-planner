import ApprovalCard from './ApprovalCard.jsx'
import SwapRequestList from './SwapRequestList.jsx'
import SwapSection from './SwapSection.jsx'

// The manager's swaps: the ones waiting for approval as cards (with the rule
// check), everything else in a table.
export default function ManagerSwapView({
  requests,
  version,
  viewer,
  busy,
  onAction,
}) {
  const waiting = requests.filter((request) => request.status === 'accepted')
  const others = requests.filter((request) => request.status !== 'accepted')

  return (
    <>
      <SwapSection
        title="Waiting for your approval"
        emptyText="Nothing is waiting for your approval."
        items={waiting}
        renderItem={(request) => (
          <ApprovalCard
            key={request.id}
            request={request}
            version={version}
            busy={busy}
            onAction={onAction}
          />
        )}
      />
      <SwapRequestList
        title="All other requests"
        requests={others}
        emptyText="No other requests yet."
        viewer={viewer}
        busy={busy}
        onAction={onAction}
      />
    </>
  )
}

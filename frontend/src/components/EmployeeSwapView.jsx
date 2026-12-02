import MySwapCard from './MySwapCard.jsx'
import SwapAnswerCard from './SwapAnswerCard.jsx'
import SwapSection from './SwapSection.jsx'

// An employee's swaps: the requests that need their answer, the ones they made,
// and (only when there are any) the requests asked of them that are answered.
export default function EmployeeSwapView({ requests, viewer, busy, onAction }) {
  // True if the signed-in employee made this request.
  const mine = (request) => request.requester.id === viewer.employeeId
  // True if this request was asked of the signed-in employee.
  const forMe = (request) => request.target.id === viewer.employeeId
  const toAnswer = requests.filter(
    (request) => forMe(request) && request.status === 'pending',
  )
  const earlier = requests.filter(
    (request) => forMe(request) && request.status !== 'pending',
  )
  // Renders one request as a card.
  const card = (request) => (
    <MySwapCard
      key={request.id}
      request={request}
      viewer={viewer}
      busy={busy}
      onAction={onAction}
    />
  )

  return (
    <>
      <SwapSection
        title="Needs your answer"
        emptyText="Nobody has asked you to take over a shift."
        items={toAnswer}
        renderItem={(request) => (
          <SwapAnswerCard
            key={request.id}
            request={request}
            busy={busy}
            onAction={onAction}
          />
        )}
      />
      <SwapSection
        title="My requests"
        emptyText="You have not asked anyone yet. Use “Request swap” on My shifts."
        items={requests.filter(mine)}
        renderItem={card}
      />
      {earlier.length > 0 && (
        <SwapSection
          title="Answered requests for me"
          items={earlier}
          renderItem={card}
        />
      )}
    </>
  )
}

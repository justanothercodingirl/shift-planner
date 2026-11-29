import Badge from './Badge.jsx'

// One made-up shift card for the login page: it shows what the app looks like
// before anyone has signed in. It is plain text, not real data.
export default function SampleShift({ when, what, filled, tone }) {
  return (
    <li className="sample-shift">
      <div>
        <strong>{when}</strong>
        <span className="muted">{what}</span>
      </div>
      <Badge tone={tone}>{filled}</Badge>
    </li>
  )
}

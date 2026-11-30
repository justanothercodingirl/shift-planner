// A ring that spins while something loads, in place of the text "Loading…".
// The label is always there for screen readers; with `inline` it is also shown
// beside a small ring (for dialogs and cards). It fades in after a moment (see
// spinner.css), so a fast load never flashes it.
export default function Spinner({ label, inline = false }) {
  return (
    <div
      className={inline ? 'spinner spinner-inline' : 'spinner'}
      role="status"
    >
      <span className="spinner-ring" aria-hidden="true" />
      <span className={inline ? 'muted' : 'visually-hidden'}>{label}</span>
    </div>
  )
}

import { useEffect, useRef } from 'react'
import AvailabilityForm from './AvailabilityForm.jsx'

// The availability form in a modal window (a bottom sheet on a phone), using
// the browser's built-in <dialog>. open says whether it is showing; entry is
// the one being edited, or null when adding. onSubmit(payload) resolves to true
// when the server accepted it.
export default function AvailabilityDialog({
  open,
  entry,
  error,
  onSubmit,
  onClose,
}) {
  const ref = useRef(null)

  useEffect(() => {
    const element = ref.current
    if (open && !element.open) element.showModal()
    if (!open && element.open) element.close()
  }, [open])

  return (
    <dialog ref={ref} className="shift-dialog" onClose={onClose}>
      {open && (
        <AvailabilityForm
          key={entry?.id ?? 'new'}
          entry={entry}
          error={error}
          onSubmit={onSubmit}
          onCancel={onClose}
        />
      )}
    </dialog>
  )
}

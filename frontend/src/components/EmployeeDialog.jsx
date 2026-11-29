import { useEffect, useRef } from 'react'
import EmployeeForm from './EmployeeForm.jsx'

// A modal window around the employee form, using the browser's built-in
// <dialog>. open says whether it is showing; employee is the one being edited,
// or null when adding. onSubmit(payload) resolves to true when the server
// accepted it; the server's error (if any) is shown at the top of the form.
export default function EmployeeDialog({
  open,
  employee,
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
    <dialog
      ref={ref}
      className="shift-dialog employee-dialog"
      onClose={onClose}
    >
      {open && (
        <EmployeeForm
          key={employee?.id ?? 'new'}
          employee={employee}
          error={error}
          onSubmit={onSubmit}
          onCancel={onClose}
        />
      )}
    </dialog>
  )
}

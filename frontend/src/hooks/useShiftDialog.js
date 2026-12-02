import { useState } from 'react'

// What the shift dialog is showing: null (closed), or { shift, date } where
// shift is null when adding and the existing shift when editing.
export default function useShiftDialog() {
  const [dialog, setDialog] = useState(null)

  return {
    dialog,
    // Opens the dialog to add a shift on this date.
    openAdd: (date) => setDialog({ shift: null, date }),
    // Opens the dialog to edit this shift.
    openEdit: (shift) => setDialog({ shift, date: shift.date }),
    // Closes the dialog.
    close: () => setDialog(null),
  }
}

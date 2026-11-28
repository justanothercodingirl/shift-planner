import { useState } from 'react'
import ErrorMessage from '../components/ErrorMessage.jsx'
import HoursTable from '../components/HoursTable.jsx'
import MonthNavigator from '../components/MonthNavigator.jsx'
import useAuth from '../hooks/useAuth.js'
import useHours from '../hooks/useHours.js'
import { addMonths, currentMonth } from '../utils/months.js'

// Planned hours per employee and month. The manager sees everyone, published and
// draft apart; an employee sees only their own published hours. The CSV file
// holds exactly what the table shows.
export default function HoursPage() {
  const { user } = useAuth()
  const [month, setMonth] = useState(currentMonth)
  const { rows, loading, error, downloading, downloadCsv } = useHours(month)
  const isManager = user?.role === 'manager'

  return (
    <main className="page page-wide">
      <div className="page-header">
        <h1>Hours</h1>
        <button type="button" onClick={downloadCsv} disabled={downloading}>
          {downloading ? 'Preparing…' : 'Export CSV'}
        </button>
      </div>
      <MonthNavigator
        month={month}
        onPrevious={() => setMonth(addMonths(month, -1))}
        onNext={() => setMonth(addMonths(month, 1))}
        onThisMonth={() => setMonth(currentMonth())}
      />
      {!isManager && (
        <p className="muted">
          Only your own published shifts are counted. A shift belongs to the
          month it starts in.
        </p>
      )}
      <ErrorMessage error={error} />
      {loading ? (
        <p>Loading…</p>
      ) : (
        <HoursTable rows={rows} showDraft={isManager} />
      )}
    </main>
  )
}

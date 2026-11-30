import { useState } from 'react'
import ErrorMessage from '../components/ErrorMessage.jsx'
import Spinner from '../components/Spinner.jsx'
import HoursSummary from '../components/HoursSummary.jsx'
import HoursTable from '../components/HoursTable.jsx'
import Icon from '../components/icons/Icon.jsx'
import MonthNavigator from '../components/MonthNavigator.jsx'
import PageHeader from '../components/PageHeader.jsx'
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
      <PageHeader title="Hours">
        <button type="button" onClick={downloadCsv} disabled={downloading}>
          <Icon name="download" size={20} />
          {downloading ? 'Preparing…' : 'Export CSV'}
        </button>
      </PageHeader>
      <p className="muted">
        {isManager
          ? 'Planned hours per person. A shift counts in the month it starts.'
          : 'Only your own published shifts are counted. A shift counts in the month it starts.'}
      </p>
      <MonthNavigator
        month={month}
        onPrevious={() => setMonth(addMonths(month, -1))}
        onNext={() => setMonth(addMonths(month, 1))}
        onThisMonth={() => setMonth(currentMonth())}
      />
      <ErrorMessage error={error} />
      {loading ? (
        <Spinner label="Loading hours" />
      ) : (
        <>
          <HoursSummary rows={rows} showDraft={isManager} />
          <HoursTable rows={rows} showDraft={isManager} />
        </>
      )}
    </main>
  )
}

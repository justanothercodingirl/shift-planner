import { useCallback, useEffect, useState } from 'react'
import { getHours, getHoursCsv } from '../api/hours.js'
import { saveFile } from '../utils/download.js'
import useAuthedRequest from './useAuthedRequest.js'

// The hours overview of one month, plus the CSV download. The loaded data
// remembers which month it belongs to, so "loading" is derived: it is simply
// "the data is for another month".
export default function useHours(month) {
  const run = useAuthedRequest()
  const [loaded, setLoaded] = useState({ month: null })
  const [downloadError, setDownloadError] = useState(null)
  const [downloading, setDownloading] = useState(false)

  useEffect(() => {
    let ignore = false
    run((token) => getHours(token, month))
      .then((data) => {
        if (!ignore) setLoaded({ month, rows: data.rows, error: null })
      })
      .catch((error) => {
        if (!ignore) setLoaded({ month, rows: [], error })
      })
    return () => {
      ignore = true
    }
  }, [run, month])

  // Fetches the month's CSV, saves it as hours-YYYY-MM.csv, and tracks the busy and error state.
  const downloadCsv = useCallback(async () => {
    setDownloadError(null)
    setDownloading(true)
    try {
      const file = await run((token) => getHoursCsv(token, month))
      saveFile(file, `hours-${month}.csv`)
    } catch (error) {
      setDownloadError(error)
    } finally {
      setDownloading(false)
    }
  }, [run, month])

  const ready = loaded.month === month
  return {
    rows: ready ? loaded.rows : [],
    loading: !ready,
    error: downloadError ?? (ready ? loaded.error : null),
    downloading,
    downloadCsv,
  }
}

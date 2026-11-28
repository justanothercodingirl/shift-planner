import { request, requestFile } from './client.js'

// Planned hours per employee for one month ('2026-12').
export function getHours(token, month) {
  return request(`/api/hours?month=${month}`, { token })
}

// The same overview as a CSV file (a Blob).
export function getHoursCsv(token, month) {
  return requestFile(`/api/hours/export?month=${month}`, { token })
}

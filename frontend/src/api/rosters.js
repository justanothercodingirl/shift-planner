import { request } from './client.js'

// The roster of one week (its Monday as YYYY-MM-DD) with its shifts, in one
// request. A week without a roster answers 404 with the code ROSTER_NOT_FOUND.
export function getRosterByWeek(token, weekStart) {
  return request(`/api/rosters/${weekStart}`, { token })
}

// Publishes a draft roster. The answer is the roster plus `warnings` (for
// example understaffed shifts): publishing still happened.
export function publishRoster(token, id) {
  return request(`/api/rosters/${id}/publish`, { method: 'POST', token })
}

// POST /api/rosters with the week's Monday: creates a draft roster.
export function createRoster(token, weekStart) {
  return request('/api/rosters', {
    method: 'POST',
    token,
    body: { weekStart },
  })
}

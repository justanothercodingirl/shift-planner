import { request } from './client.js'

// POST /api/rosters/{rosterId}/shifts: adds a shift to a roster.
export function createShift(token, rosterId, shift) {
  return request(`/api/rosters/${rosterId}/shifts`, {
    method: 'POST',
    token,
    body: shift,
  })
}

// PUT /api/shifts/{id}: changes a shift.
export function updateShift(token, id, shift) {
  return request(`/api/shifts/${id}`, { method: 'PUT', token, body: shift })
}

// DELETE /api/shifts/{id}: removes a shift and its assignments.
export function deleteShift(token, id) {
  return request(`/api/shifts/${id}`, { method: 'DELETE', token })
}

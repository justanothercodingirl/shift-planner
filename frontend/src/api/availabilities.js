import { request } from './client.js'

// GET /api/employees/{employeeId}/availabilities: the employee's availability entries.
export function listAvailabilities(token, employeeId) {
  return request(`/api/employees/${employeeId}/availabilities`, { token })
}

// POST /api/employees/{employeeId}/availabilities: adds an availability entry.
export function createAvailability(token, employeeId, availability) {
  return request(`/api/employees/${employeeId}/availabilities`, {
    method: 'POST',
    token,
    body: availability,
  })
}

// PUT /api/availabilities/{id}: replaces an availability entry.
export function updateAvailability(token, id, availability) {
  return request(`/api/availabilities/${id}`, {
    method: 'PUT',
    token,
    body: availability,
  })
}

// DELETE /api/availabilities/{id}: removes an availability entry.
export function deleteAvailability(token, id) {
  return request(`/api/availabilities/${id}`, { method: 'DELETE', token })
}

import { request } from './client.js'

// POST /api/shifts/{shiftId}/assignments: puts an employee on a shift.
export function assignEmployee(token, shiftId, employeeId) {
  return request(`/api/shifts/${shiftId}/assignments`, {
    method: 'POST',
    token,
    body: { employeeId },
  })
}

// DELETE /api/assignments/{assignmentId}: takes someone off a shift.
export function unassign(token, assignmentId) {
  return request(`/api/assignments/${assignmentId}`, {
    method: 'DELETE',
    token,
  })
}

import { request } from './client.js'

// GET /api/employees: all employees (manager only).
export function listEmployees(token) {
  return request('/api/employees', { token })
}

// POST /api/employees: creates an employee together with their login.
export function createEmployee(token, employee) {
  return request('/api/employees', { method: 'POST', token, body: employee })
}

// PUT /api/employees/{id}: updates an employee's details.
export function updateEmployee(token, id, employee) {
  return request(`/api/employees/${id}`, {
    method: 'PUT',
    token,
    body: employee,
  })
}

// POST /api/employees/{id}/deactivate: marks an employee inactive.
export function deactivateEmployee(token, id) {
  return request(`/api/employees/${id}/deactivate`, { method: 'POST', token })
}

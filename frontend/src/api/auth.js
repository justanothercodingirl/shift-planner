import { request } from './client.js'

// POST /api/login with the credentials; returns the JWT string from the answer.
export async function login(email, password) {
  const data = await request('/api/login', {
    method: 'POST',
    body: { email, password },
  })
  return data.token
}

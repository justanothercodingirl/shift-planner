// The one place that talks to the server. Components never call fetch directly.

// The error every failed request throws: HTTP status, API error code, message and rule violations.
export class ApiError extends Error {
  constructor({ status, code, message, violations = [] }) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.code = code
    this.violations = violations
  }
}

// Fetches a file (for example a CSV export) as a Blob. Errors have the same shape
// as in request(). A plain link cannot send the token, which is why this exists.
export async function requestFile(path, { token } = {}) {
  let response
  try {
    response = await fetch(path, {
      headers: token ? { Authorization: `Bearer ${token}` } : {},
    })
  } catch {
    throw new ApiError({
      status: 0,
      code: 'NETWORK_ERROR',
      message: 'Could not reach the server. Please try again.',
    })
  }

  if (!response.ok) {
    const error = (await response.json().catch(() => null))?.error
    throw new ApiError({
      status: response.status,
      code: error?.code ?? 'UNKNOWN_ERROR',
      message: error?.message ?? 'Something went wrong.',
      violations: error?.violations ?? [],
    })
  }

  return response.blob()
}

// The one fetch wrapper: sends JSON with the bearer token, returns the parsed JSON, and throws an ApiError on a network or HTTP error.
export async function request(path, { method = 'GET', body, token } = {}) {
  const headers = { Accept: 'application/json' }
  if (body !== undefined) headers['Content-Type'] = 'application/json'
  if (token) headers.Authorization = `Bearer ${token}`

  let response
  try {
    response = await fetch(path, {
      method,
      headers,
      body: body === undefined ? undefined : JSON.stringify(body),
    })
  } catch {
    throw new ApiError({
      status: 0,
      code: 'NETWORK_ERROR',
      message: 'Could not reach the server. Please try again.',
    })
  }

  const data = await response.json().catch(() => null)

  if (!response.ok) {
    // Every API error has the shape { error: { code, message, violations? } }.
    const error = data?.error
    throw new ApiError({
      status: response.status,
      code: error?.code ?? 'UNKNOWN_ERROR',
      message: error?.message ?? 'Something went wrong.',
      violations: error?.violations ?? [],
    })
  }

  return data
}

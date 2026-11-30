// The payload of a JWT as an object, or null when the text is not a token.
function readPayload(token) {
  try {
    const payload = token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/')
    const bytes = Uint8Array.from(atob(payload), (char) => char.charCodeAt(0))
    return JSON.parse(new TextDecoder().decode(bytes))
  } catch {
    return null
  }
}

// Reads the email, name, role and employee id out of a JWT so the UI can show
// who is signed in and build the URLs of their own data. A login without an
// Employee record has no name, so it is greeted by the part of the email before
// the @.
// This is for display only: the server checks the token's signature and
// enforces permissions, never the browser.
export function decodeToken(token) {
  const payload = readPayload(token)
  if (!payload?.username) return null

  const { username, roles = [], employeeId = null, name = null } = payload
  return {
    email: username,
    name: name || username.split('@')[0],
    role: roles.includes('ROLE_MANAGER') ? 'manager' : 'employee',
    employeeId,
  }
}

// True when the token is past its expiry time (its exp claim), or is not a
// readable token at all. Used to drop a saved token at start instead of showing
// the app and failing on the first request; the server still decides what is valid.
export function isExpired(token, now = Date.now()) {
  const payload = readPayload(token)
  return typeof payload?.exp !== 'number' || payload.exp * 1000 <= now
}

// Keeps the login token in the browser's sessionStorage, so a page refresh does
// not log the user out. It is forgotten when the tab is closed and is never
// shared with other tabs. Every call is guarded: a browser can block storage
// (a private window, strict settings), and then the login simply does not
// survive a refresh, as before.
const KEY = 'shiftPlannerToken'

export function readToken() {
  try {
    return sessionStorage.getItem(KEY)
  } catch {
    return null
  }
}

export function saveToken(token) {
  try {
    sessionStorage.setItem(KEY, token)
  } catch {
    // Storage is blocked: the token stays in memory only.
  }
}

export function clearToken() {
  try {
    sessionStorage.removeItem(KEY)
  } catch {
    // Nothing was stored, so there is nothing to clear.
  }
}

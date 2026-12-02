// Keeps the login token in the browser's sessionStorage, so a page refresh does
// not log the user out. It is forgotten when the tab is closed and is never
// shared with other tabs. Every call is guarded: a browser can block storage
// (a private window, strict settings), and then the login simply does not
// survive a refresh, as before.
const KEY = 'shiftPlannerToken'

// The saved token, or null when there is none or the browser blocks storage.
export function readToken() {
  try {
    return sessionStorage.getItem(KEY)
  } catch {
    return null
  }
}

// Saves the token in sessionStorage; blocked storage is ignored.
export function saveToken(token) {
  try {
    sessionStorage.setItem(KEY, token)
  } catch {
    // Storage is blocked: the token stays in memory only.
  }
}

// Removes the saved token; blocked storage is ignored.
export function clearToken() {
  try {
    sessionStorage.removeItem(KEY)
  } catch {
    // Nothing was stored, so there is nothing to clear.
  }
}

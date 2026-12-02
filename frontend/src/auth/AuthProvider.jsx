import { useCallback, useMemo, useState } from 'react'
import { login as loginRequest } from '../api/auth.js'
import { AuthContext } from './AuthContext.js'
import { decodeToken, isExpired } from './decodeToken.js'
import { clearToken, readToken, saveToken } from './tokenStorage.js'

// The token saved by an earlier page load of this tab, if it is still usable.
// An expired or unreadable one is thrown away. It is read straight away (not in
// an effect), so a refresh never shows the login page for a moment.
function startingToken() {
  const saved = readToken()
  if (saved === null) return null
  if (isExpired(saved)) {
    clearToken()
    return null
  }
  return saved
}

// The token is kept in sessionStorage (see DECISIONS.md): a refresh keeps the
// user logged in, closing the tab logs them out. Logging out, and a 401 from the
// server, clear it.
export default function AuthProvider({ children }) {
  const [token, setToken] = useState(startingToken)

  // Calls the login API, saves the token to sessionStorage and into state.
  const login = useCallback(async (email, password) => {
    const received = await loginRequest(email, password)
    saveToken(received)
    setToken(received)
  }, [])

  // Clears the saved token and the token state.
  const logout = useCallback(() => {
    clearToken()
    setToken(null)
  }, [])

  const value = useMemo(
    () => ({
      token,
      user: token ? decodeToken(token) : null,
      isAuthenticated: token !== null,
      login,
      logout,
    }),
    [token, login, logout],
  )

  return <AuthContext value={value}>{children}</AuthContext>
}

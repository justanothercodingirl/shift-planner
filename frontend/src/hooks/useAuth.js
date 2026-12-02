import { useContext } from 'react'
import { AuthContext } from '../auth/AuthContext.js'

// The auth context (token, user, login, logout); throws when used outside AuthProvider.
export default function useAuth() {
  const context = useContext(AuthContext)
  if (context === null) {
    throw new Error('useAuth must be used inside <AuthProvider>')
  }
  return context
}

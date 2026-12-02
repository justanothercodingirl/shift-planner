import { Navigate, Outlet } from 'react-router-dom'
import useAuth from '../hooks/useAuth.js'

// Shows the nested pages to a signed-in user, otherwise sends them to the login.
export default function ProtectedRoute() {
  const { isAuthenticated } = useAuth()

  return isAuthenticated ? <Outlet /> : <Navigate to="/login" replace />
}

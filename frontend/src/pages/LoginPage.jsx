import { Navigate } from 'react-router-dom'
import Brand from '../components/Brand.jsx'
import ErrorMessage from '../components/ErrorMessage.jsx'
import LoginForm from '../components/LoginForm.jsx'
import LoginIntro from '../components/LoginIntro.jsx'
import useAuth from '../hooks/useAuth.js'
import useLogin from '../hooks/useLogin.js'

// The sign-in page; a signed-in user is sent straight to the home page.
export default function LoginPage() {
  const { isAuthenticated } = useAuth()
  const { submit, loading, error } = useLogin()

  if (isAuthenticated) return <Navigate to="/" replace />

  return (
    <main className="login">
      <LoginIntro />
      <section className="login-panel">
        <div className="login-box">
          <div className="login-brand login-brand-phone">
            <Brand />
          </div>
          <h1>Sign in</h1>
          <p className="muted">Use the email your manager set up for you.</p>
          <ErrorMessage error={error} />
          <LoginForm onSubmit={submit} loading={loading} />
          <p className="login-hint muted">
            Forgot your password? Ask your manager to set a new one.
          </p>
        </div>
      </section>
    </main>
  )
}

import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { BrowserRouter } from 'react-router-dom'
import './styles/tokens.css'
import './styles/base.css'
import './styles/layout.css'
import './styles/dialog.css'
import './styles/login.css'
import './styles/navigator.css'
import './styles/roster.css'
import './styles/table.css'
import './styles/employees.css'
import './styles/swaps.css'
import './styles/my-shifts.css'
import './styles/availability.css'
import './styles/hours.css'
import './styles/spinner.css'
import './index.css'
import App from './App.jsx'
import AuthProvider from './auth/AuthProvider.jsx'

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <BrowserRouter>
      <AuthProvider>
        <App />
      </AuthProvider>
    </BrowserRouter>
  </StrictMode>,
)

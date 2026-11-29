import { useLocation } from 'react-router-dom'
import { ROLE_LABELS } from '../constants/options.js'
import Avatar from './Avatar.jsx'
import Badge from './Badge.jsx'

// The phone header has room for the person's initials only, so tapping them
// opens a small panel with the name, the role and Log out. Hidden from 768 px.
// Keyed by the path, so the panel closes again whenever the page changes.
export default function UserMenu({ name, role, onLogout }) {
  const { pathname } = useLocation()

  return (
    <details className="user-menu" key={pathname}>
      <summary aria-label={`Account of ${name}`}>
        <Avatar name={name} />
      </summary>
      <div className="user-menu-panel">
        <span className="app-user-name">{name}</span>
        <Badge>{ROLE_LABELS[role]}</Badge>
        <button type="button" onClick={onLogout}>
          Log out
        </button>
      </div>
    </details>
  )
}

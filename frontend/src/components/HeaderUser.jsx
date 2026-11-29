import { ROLE_LABELS } from '../constants/options.js'
import Badge from './Badge.jsx'

// Who is signed in, with a role badge and Log out (desktop header).
export default function HeaderUser({ name, role, onLogout }) {
  return (
    <div className="app-user">
      <span className="app-user-name">{name}</span>
      <Badge>{ROLE_LABELS[role]}</Badge>
      <button type="button" onClick={onLogout}>
        Log out
      </button>
    </div>
  )
}

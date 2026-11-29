import { NavLink } from 'react-router-dom'
import Icon from './icons/Icon.jsx'

// The bottom tab bar of the phone layout (employees): icon over a short label,
// the open page in accent-ink on a soft pill. Hidden from 768 px, where the
// header navigation takes over.
export default function TabBar({ items }) {
  return (
    <nav className="tab-bar" aria-label="Main">
      {items.map((item) => (
        <NavLink key={item.to} to={item.to}>
          <span className="tab-bar-icon">
            <Icon name={item.icon} />
          </span>
          {item.tabLabel}
        </NavLink>
      ))}
    </nav>
  )
}

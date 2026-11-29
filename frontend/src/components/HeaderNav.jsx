import { NavLink } from 'react-router-dom'

// The page links in the header. Employees get theirs from the tab bar on a
// phone, so their links only show from the desktop width (hiddenOnPhone).
export default function HeaderNav({ items, hiddenOnPhone = false }) {
  return (
    <nav
      className={hiddenOnPhone ? 'app-nav app-nav-desktop-only' : 'app-nav'}
      aria-label="Main"
    >
      {items.map((item) => (
        <NavLink key={item.to} to={item.to}>
          {item.label}
        </NavLink>
      ))}
    </nav>
  )
}

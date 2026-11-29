import { Link, Outlet } from 'react-router-dom'
import { EMPLOYEE_NAV, MANAGER_NAV } from '../constants/navigation.js'
import useAuth from '../hooks/useAuth.js'
import HeaderNav from './HeaderNav.jsx'
import HeaderUser from './HeaderUser.jsx'
import Logo from './Logo.jsx'
import TabBar from './TabBar.jsx'
import UserMenu from './UserMenu.jsx'

// The frame around every signed-in page. Desktop: header with the page links,
// the person's name, role and Log out. Phone: a slim header with their initials
// and, for employees, a tab bar at the bottom. A manager keeps the page links
// in a row below the header.
export default function AppLayout() {
  const { user, logout } = useAuth()
  const isManager = user?.role === 'manager'
  const items = isManager ? MANAGER_NAV : EMPLOYEE_NAV
  const person = { name: user?.name ?? '', role: user?.role, onLogout: logout }

  return (
    <div className={isManager ? 'layout' : 'layout layout-has-tabs'}>
      <header className="app-header">
        <div className="app-header-inner">
          <Link to="/" className="app-brand">
            <Logo />
            Shift Planner
          </Link>
          <HeaderNav items={items} hiddenOnPhone={!isManager} />
          <HeaderUser {...person} />
          <UserMenu {...person} />
        </div>
      </header>
      <Outlet />
      {!isManager && <TabBar items={items} />}
    </div>
  )
}

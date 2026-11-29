// The pages each role can open, in navigation order. label is the header text;
// tabLabel and icon are for the phone tab bar (employees only).
export const MANAGER_NAV = [
  { to: '/roster', label: 'Roster' },
  { to: '/employees', label: 'Employees' },
  { to: '/swaps', label: 'Swaps' },
  { to: '/hours', label: 'Hours' },
]

export const EMPLOYEE_NAV = [
  {
    to: '/my-shifts',
    label: 'My shifts',
    tabLabel: 'My shifts',
    icon: 'calendar',
  },
  {
    to: '/availability',
    label: 'My availability',
    tabLabel: 'Availability',
    icon: 'clock',
  },
  { to: '/swaps', label: 'Swaps', tabLabel: 'Swaps', icon: 'swap' },
  { to: '/hours', label: 'Hours', tabLabel: 'Hours', icon: 'hours' },
]

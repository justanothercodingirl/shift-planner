import { CONTRACT_TYPES, labelOf } from '../constants/options.js'
import Avatar from './Avatar.jsx'
import Badge from './Badge.jsx'
import PositionBadges from './PositionBadges.jsx'

// One employee. The data-label attributes are the field names a phone shows in
// front of each value when the table turns into cards. A deactivated employee
// is greyed and can only be edited.
export default function EmployeeRow({ employee, onEdit, onDeactivate }) {
  return (
    <tr className={employee.active ? undefined : 'inactive'}>
      <td className="name-cell">
        <span className="person-cell">
          <Avatar name={employee.name} />
          {employee.name}
        </span>
      </td>
      <td data-label="Email">{employee.email}</td>
      <td data-label="Positions">
        <PositionBadges employee={employee} />
      </td>
      <td data-label="Contract">
        {labelOf(CONTRACT_TYPES, employee.contractType)}
      </td>
      <td data-label="Max hours">{employee.maxWeeklyHours} h</td>
      <td data-label="Status">
        <Badge tone={employee.active ? 'success' : 'neutral'}>
          {employee.active ? 'Active' : 'Inactive'}
        </Badge>
      </td>
      <td className="actions">
        <button type="button" onClick={() => onEdit(employee)}>
          Edit
        </button>
        {employee.active && (
          <button type="button" onClick={() => onDeactivate(employee)}>
            Deactivate
          </button>
        )}
      </td>
    </tr>
  )
}

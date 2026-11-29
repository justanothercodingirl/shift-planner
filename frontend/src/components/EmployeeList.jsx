import { activeFirst } from '../utils/employees.js'
import EmployeeRow from './EmployeeRow.jsx'

// The employees as a table; on a phone every row becomes a card.
export default function EmployeeList({ employees, onEdit, onDeactivate }) {
  if (employees.length === 0) return <p>No employees yet.</p>

  return (
    <table className="data-table data-table-stack employee-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Positions</th>
          <th>Contract</th>
          <th>Max hours</th>
          <th>Status</th>
          <th />
        </tr>
      </thead>
      <tbody>
        {activeFirst(employees).map((employee) => (
          <EmployeeRow
            key={employee.id}
            employee={employee}
            onEdit={onEdit}
            onDeactivate={onDeactivate}
          />
        ))}
      </tbody>
    </table>
  )
}

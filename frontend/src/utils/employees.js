// "5 active · 1 inactive" (the inactive part is left out when nobody is inactive).
export function describeEmployeeCounts(employees) {
  const active = employees.filter((employee) => employee.active).length
  const inactive = employees.length - active
  return inactive > 0
    ? `${active} active · ${inactive} inactive`
    : `${active} active`
}

// Active people first, deactivated ones at the end; each group keeps the order
// the server sent (by name).
export function activeFirst(employees) {
  return [...employees].sort((a, b) => Number(b.active) - Number(a.active))
}

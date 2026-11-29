// An end time earlier than the start time means the shift ends the next day.
// 'HH:MM' strings compare correctly as plain text.
export function isOvernight(shift) {
  return shift.endTime < shift.startTime
}

// How many more people a shift still needs (0 when it is fully staffed).
export function missingPeople(shift) {
  return Math.max(0, shift.headcount - shift.assignments.length)
}

// How many of the shifts have fewer people than they need.
export function countUnderstaffed(shifts) {
  return shifts.filter((shift) => missingPeople(shift) > 0).length
}

// "8 shifts planned", "1 shift planned"
export function describeShiftCount(count) {
  return `${count} ${count === 1 ? 'shift' : 'shifts'} planned`
}

// Groups shifts that are already in time order by their roster week, keeping the order:
// [{ weekStart: '2026-11-30', shifts: [...] }, ...]
export function groupByWeek(shifts) {
  const weeks = []
  for (const shift of shifts) {
    const last = weeks[weeks.length - 1]
    if (last && last.weekStart === shift.weekStart) last.shifts.push(shift)
    else weeks.push({ weekStart: shift.weekStart, shifts: [shift] })
  }
  return weeks
}

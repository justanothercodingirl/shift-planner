// Choices shown in forms and tables. The values are exactly the API's enum values.

export const POSITIONS = [
  { value: 'barista', label: 'Barista' },
  { value: 'service', label: 'Service' },
  { value: 'kitchen', label: 'Kitchen' },
  { value: 'bar', label: 'Bar' },
  { value: 'shift_lead', label: 'Shift lead' },
]

// suggestedHours are the defaults from SPEC.md; the manager can change them.
export const CONTRACT_TYPES = [
  { value: 'full_time', label: 'Full time', suggestedHours: 40 },
  { value: 'part_time', label: 'Part time', suggestedHours: 20 },
  { value: 'working_student', label: 'Working student', suggestedHours: 20 },
  { value: 'mini_job', label: 'Mini job', suggestedHours: 10 },
]

export const WEEKDAYS = [
  { value: 'monday', label: 'Monday' },
  { value: 'tuesday', label: 'Tuesday' },
  { value: 'wednesday', label: 'Wednesday' },
  { value: 'thursday', label: 'Thursday' },
  { value: 'friday', label: 'Friday' },
  { value: 'saturday', label: 'Saturday' },
  { value: 'sunday', label: 'Sunday' },
]

export const AVAILABILITY_TYPES = [
  {
    value: 'unavailable',
    label: 'Cannot work',
    description: 'You will not be assigned in this window.',
  },
  {
    value: 'preferred',
    label: 'Would prefer',
    description: 'A hint for your manager, not a rule.',
  },
]

// Whether an availability entry repeats every week or applies to one date.
export const REPEATS = [
  { value: 'weekly', label: 'Every week' },
  { value: 'date', label: 'One day only' },
]

// The statuses of a swap request, with the badge colour that fits each.
export const SWAP_STATUSES = [
  { value: 'pending', label: 'Waiting for colleague', tone: 'warning' },
  { value: 'accepted', label: 'Waiting for manager', tone: 'info' },
  { value: 'declined', label: 'Declined', tone: 'neutral' },
  { value: 'approved', label: 'Approved', tone: 'success' },
  { value: 'rejected', label: 'Rejected', tone: 'error' },
  { value: 'cancelled', label: 'Cancelled', tone: 'neutral' },
]

// The label of the option with this value, or the raw value when it is unknown.
export function labelOf(options, value) {
  return options.find((option) => option.value === value)?.label ?? value
}

// The role of a signed-in person as shown in the header.
export const ROLE_LABELS = { manager: 'Manager', employee: 'Employee' }

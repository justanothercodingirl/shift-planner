import { labelOf, POSITIONS } from '../constants/options.js'
import Badge from './Badge.jsx'

// An employee's positions as badges: the main one in the accent colour, the
// additional ones in grey. A deactivated employee's are all grey.
export default function PositionBadges({ employee }) {
  const positions = [employee.position, ...(employee.additionalPositions ?? [])]

  return (
    <div className="position-badges">
      {positions.map((position, index) => (
        <Badge
          key={position}
          tone={employee.active && index === 0 ? 'accent' : 'neutral'}
        >
          {labelOf(POSITIONS, position)}
        </Badge>
      ))}
    </div>
  )
}

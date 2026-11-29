import { initialsOf } from '../utils/names.js'

// A soft circle with a person's initials. The name is read out by screen
// readers through the title, so the letters stay decorative.
export default function Avatar({ name }) {
  return (
    <span className="avatar" title={name} aria-hidden="true">
      {initialsOf(name)}
    </span>
  )
}

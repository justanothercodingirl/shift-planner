import { ICON_PATHS } from './paths.js'

// One inline SVG line icon by name. It takes the text colour of its parent
// (currentColor) and is hidden from screen readers: the label next to it says
// what it means.
export default function Icon({ name, size = 24 }) {
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
      focusable="false"
    >
      <path d={ICON_PATHS[name]} />
    </svg>
  )
}

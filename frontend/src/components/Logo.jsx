// The Shift Planner mark: a terracotta tile with three roster bars.
// Decorative: the product name is always written next to it.
export default function Logo({ size = 40 }) {
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 40 40"
      aria-hidden="true"
      focusable="false"
    >
      <rect width="40" height="40" rx="10" fill="#c2542d" />
      <rect x="9" y="11" width="22" height="5" rx="2.5" fill="#ffffff" />
      <rect x="9" y="18" width="17" height="5" rx="2.5" fill="#ffffff" />
      <rect x="9" y="25" width="12" height="5" rx="2.5" fill="#f6c9b8" />
    </svg>
  )
}

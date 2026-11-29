// A small label such as "Active" or "Draft". Text is always shown; the tone only
// picks a colour pair from the design tokens.
// tone: neutral | accent | success | warning | error | info | solid (filled accent)
export default function Badge({ tone = 'neutral', children }) {
  return <span className={`badge badge-${tone}`}>{children}</span>
}

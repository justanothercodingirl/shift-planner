// One big number with its label, e.g. "Published" and "12 h". highlighted
// gives the card the soft accent colour.
export default function StatCard({ label, value, highlighted = false }) {
  return (
    <div className={highlighted ? 'stat-card stat-card-accent' : 'stat-card'}>
      <span className="stat-label">{label}</span>
      <strong className="stat-value">{value}</strong>
    </div>
  )
}

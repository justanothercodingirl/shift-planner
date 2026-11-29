// The top of a page: the title with an optional line under it, and the page's
// main buttons (children) on the right.
export default function PageHeader({ title, subtitle, children }) {
  return (
    <div className="page-header">
      <div>
        <h1>{title}</h1>
        {subtitle && <p className="muted page-subtitle">{subtitle}</p>}
      </div>
      {children}
    </div>
  )
}

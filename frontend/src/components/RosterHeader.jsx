import Badge from './Badge.jsx'
import Icon from './icons/Icon.jsx'
import PublishButton from './PublishButton.jsx'

// The page title with the roster's status. A draft also shows how many shifts
// are still understaffed (counted from the cards below) and the Publish button.
export default function RosterHeader({
  roster,
  understaffed,
  onPublish,
  publishing,
}) {
  const published = roster?.status === 'published'

  return (
    <div className="page-header">
      <div className="title-with-badge">
        <h1>Roster</h1>
        {roster && (
          <Badge tone={published ? 'success' : 'neutral'}>
            {published ? 'Published' : 'Draft'}
          </Badge>
        )}
      </div>
      {roster && !published && (
        <div className="header-actions">
          {understaffed > 0 && (
            <span className="chip chip-warning">
              <Icon name="warning" size={18} />
              {understaffed} {understaffed === 1 ? 'shift' : 'shifts'}{' '}
              understaffed
            </span>
          )}
          <PublishButton onPublish={onPublish} busy={publishing} />
        </div>
      )}
    </div>
  )
}

// A titled group of swap cards, or one sentence when there are none.
// renderItem(item) draws one card.
export default function SwapSection({ title, emptyText, items, renderItem }) {
  return (
    <section>
      <h2>{title}</h2>
      {items.length === 0 ? (
        <p className="muted">{emptyText}</p>
      ) : (
        <div className="swap-cards">{items.map(renderItem)}</div>
      )}
    </section>
  )
}

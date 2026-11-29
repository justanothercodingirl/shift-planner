// A labelled input. hint is an optional helper line under the field; error is
// a message that replaces the hint and turns the border red.
export default function TextField({
  label,
  type = 'text',
  value,
  onChange,
  autoComplete,
  hint,
  error,
  ...inputProps
}) {
  return (
    <label className="text-field">
      <span>{label}</span>
      <input
        type={type}
        value={value}
        onChange={(event) => onChange(event.target.value)}
        autoComplete={autoComplete}
        aria-invalid={error ? 'true' : undefined}
        required
        {...inputProps}
      />
      {error ? (
        <span className="field-error" role="alert">
          {error}
        </span>
      ) : (
        hint && <span className="field-hint">{hint}</span>
      )}
    </label>
  )
}

// A labelled input. hint is an optional helper line under the field.
export default function TextField({
  label,
  type = 'text',
  value,
  onChange,
  autoComplete,
  hint,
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
        required
        {...inputProps}
      />
      {hint && <span className="field-hint">{hint}</span>}
    </label>
  )
}

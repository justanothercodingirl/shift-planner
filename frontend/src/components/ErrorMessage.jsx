// The one component that shows API errors (message plus rule/validation violations).
// A broken rule is listed as its CODE in bold, then the reason. A form validation
// error only shows the reason, because its code is a field name, not for people.
export default function ErrorMessage({ error }) {
  if (!error) return null

  const showCodes = error.code === 'RULE_VIOLATION'

  return (
    <div className="error-message" role="alert">
      <p>{error.message}</p>
      {error.violations?.length > 0 && (
        <ul>
          {error.violations.map((violation) => (
            <li key={`${violation.code}-${violation.reason}`}>
              {showCodes && <strong>{violation.code}</strong>}{' '}
              {violation.reason}
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}

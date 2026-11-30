import ErrorMessage from './ErrorMessage.jsx'
import Spinner from './Spinner.jsx'
import Icon from './icons/Icon.jsx'

// What the rules say about a colleague taking over a shift: a green line when
// everything passes, otherwise the same error box as everywhere with every broken
// rule (its code in bold, then the reason). check is the result of useSwapCheck.
export default function RuleCheck({ check, colleague }) {
  if (check.loading) {
    return <Spinner label={`Checking the rules for ${colleague}`} inline />
  }
  if (check.error) return <ErrorMessage error={check.error} />
  if (check.violations.length === 0) {
    return (
      <p className="check-ok">
        <Icon name="check" size={20} />
        All rules pass for {colleague}
      </p>
    )
  }

  const count = check.violations.length
  return (
    <ErrorMessage
      error={{
        code: 'RULE_VIOLATION',
        message: `This swap breaks ${count} ${count === 1 ? 'rule' : 'rules'} for ${colleague}.`,
        violations: check.violations,
      }}
    />
  )
}

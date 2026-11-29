import Brand from './Brand.jsx'
import SampleShift from './SampleShift.jsx'

// Made-up examples for the login page. The text always says how many places are
// filled; the colour only repeats it.
const SAMPLE_SHIFTS = [
  {
    when: 'Sat 08:00–14:00',
    what: 'Barista · Anna, Max',
    filled: '2 of 2',
    tone: 'success',
  },
  {
    when: 'Wed 08:00–14:00',
    what: 'Barista · Max · needs 1 more',
    filled: '1 of 2',
    tone: 'warning',
  },
  {
    when: 'Sun 10:00–16:00',
    what: 'Service · Ben',
    filled: '1 of 1',
    tone: 'success',
  },
]

// The left half of the desktop login page: what the app is for. Hidden on a phone.
export default function LoginIntro() {
  return (
    <section className="login-intro">
      <div className="login-intro-inner">
        <div className="login-brand">
          <Brand />
        </div>
        <h2 className="login-headline">
          The week&apos;s roster, in one place.
        </h2>
        <p className="muted">
          Managers build the week. Staff see their shifts, set availability and
          swap with a colleague.
        </p>
        <ul className="sample-shifts">
          {SAMPLE_SHIFTS.map((shift) => (
            <SampleShift key={shift.when} {...shift} />
          ))}
        </ul>
      </div>
    </section>
  )
}

import { useEffect, useState } from 'react'
import { checkSwap } from '../api/swaps.js'
import useAuthedRequest from './useAuthedRequest.js'

// The rules the colleague of one swap request would break if the manager
// approved it now. It is read again whenever the list of requests is reloaded
// (version changes), so the card never shows an old answer. The answer remembers
// which request and version it belongs to, so "loading" is derived.
export default function useSwapCheck(requestId, version) {
  const run = useAuthedRequest()
  const [loaded, setLoaded] = useState({ key: null })
  const key = `${requestId}:${version}`

  useEffect(() => {
    let ignore = false
    run((token) => checkSwap(token, requestId))
      .then((result) => {
        if (!ignore)
          setLoaded({ key, violations: result.violations, error: null })
      })
      .catch((error) => {
        if (!ignore) setLoaded({ key, violations: [], error })
      })
    return () => {
      ignore = true
    }
  }, [run, requestId, key])

  const ready = loaded.key === key
  return {
    violations: ready ? loaded.violations : [],
    error: ready ? loaded.error : null,
    loading: !ready,
  }
}

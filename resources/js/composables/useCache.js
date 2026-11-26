import { reactive } from 'vue'

export function useCache(maxSize = 50) {
  const cache = reactive(new Map())

  function setCache(key, value) {
    if (cache.has(key)) {
      cache.delete(key)
    }

    cache.set(key, value)

    if (cache.size > maxSize) {
      const oldestKey = cache.keys().next().value
      cache.delete(oldestKey)
    }
  }

  function getCache(key) {
    if (!cache.has(key)) return null

    // Mark as recently used
    const value = cache.get(key)
    cache.delete(key)
    cache.set(key, value)
    return value
  }

  function hasCache(key) {
    return cache.has(key)
  }

  function clearCache() {
    cache.clear()
  }

  function cacheSize() {
    return cache.size
  }

  return {
    getCache,
    setCache,
    hasCache,
    clearCache,
    cacheSize,
  }
}

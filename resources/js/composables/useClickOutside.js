// composables/useClickOutside.js
import { onMounted, onBeforeUnmount } from 'vue'

export function useClickOutside(targets, handler) {
  function listener(event) {
    const els = Array.isArray(targets) ? targets : [targets]

    for (const el of els) {
      if (el.value && el.value.contains(event.target)) {
        return
      }
    }

    handler(event)
  }

  onMounted(() => {
    document.addEventListener('mousedown', listener)
  })

  onBeforeUnmount(() => {
    document.removeEventListener('mousedown', listener)
  })
}

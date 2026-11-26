import { ref, watch, onBeforeUnmount } from 'vue';
import { createPopper } from '@popperjs/core';

export function usePopper(referenceEl, popperEl, options = {}) {
    const open = ref(false);

    let popper = null;

    const defaultOptions = {
        placement: 'bottom-end',
        strategy: 'fixed',
        modifiers: [
            { name: 'offset', options: { offset: [0, 8] } },
            { name: 'preventOverflow', options: { padding: 8 } },
            { name: 'flip', options: { fallbackPlacements: ['top', 'bottom'] } },
        ],
    };

    function create() {
        if (!referenceEl.value || !popperEl.value) return;

        popper = createPopper(
            referenceEl.value,
            popperEl.value,
            { ...defaultOptions, ...options }
        );
    }

    function destroy() {
        if (popper) {
            popper.destroy();
            popper = null;
        }
    }

    watch(open, (value) => {
        if (value) create();
        else destroy();
    });

    onBeforeUnmount(destroy);

    return {
        referenceEl,
        popperEl,
        open,
        show: () => (open.value = true),
        hide: () => (open.value = false),
        toggle: () => (open.value = !open.value),
    };
}

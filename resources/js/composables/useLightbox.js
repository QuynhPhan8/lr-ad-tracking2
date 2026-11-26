// composables/useLightbox.js
import { onMounted, onUnmounted, nextTick } from 'vue';
import GLightbox from 'glightbox';

export function useLightbox({
    selector = '.glightbox',
    options = {},
    observe = false,
    observeTarget = null,
} = {}) {

    let instance = null;
    let observer = null;

    const init = () => {
        if (!instance) {
            instance = GLightbox({ selector, ...options });
        } else {
            instance.reload(); // lightbox already exists → just reload
        }
    };

    const reload = (waitForNextTick = true) => {
        if (!instance) return;

        if (waitForNextTick) {
            nextTick(() => {
                instance.reload();
            });
        } else {
            instance.reload();
        }
    }

    const destroy = () => {
        if (instance) {
            instance.destroy(); // Clean up instance
            instance = null;
        }
        if (observer) {
            observer.disconnect(); // Disconnect observer
            observer = null;
        }
    }

    const resolveTarget = () => {
        let target = observeTarget;

        if (!target) {
            console.warn('[useLightbox] Could not resolve observeTarget to a DOM element:', target);
            observe = false;
            return null;
        }

        // Vue ref or computed
        if (typeof target === 'object' && 'value' in target) {
            target = target.value;
        }

        // CSS selector
        if (typeof target === 'string') {
            target = document.querySelector(target);
        }

        if (!(target instanceof Element)) {
            console.warn('[useLightbox] Could not resolve observeTarget to a DOM element:', target);
            observe = false;
            return null;
        }

        return target;
    }

    const setupObserver = () => {
        const target = resolveTarget();

        if (!observe || !target || typeof MutationObserver === 'undefined') return;

        observer = new MutationObserver(() => {
            if (instance) instance.reload();
        });

        observer.observe(target, {
            childList: true,
            subtree: true,
        });
    }

    onMounted(() => {
        init();

        if (observe) {
            setupObserver();
        }
    });

    onUnmounted(() => {
        destroy();
    });

    return {
        reload,
        destroy,
        reinit: init,
    }
}

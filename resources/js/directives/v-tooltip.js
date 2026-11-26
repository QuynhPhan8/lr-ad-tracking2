import { createPopper } from '@popperjs/core';

export default {
    mounted(el, binding, vnode) {
        // this will be called for both `mounted` and `updated`
        el.addEventListener('mouseenter', function () {
            let content = el.getAttribute('aria-label');
            if (!content || content.length == 0) {
                content = binding.value;
            }
            if (!content || content.length == 0) {
                return;
            }
            let placement = 'top';
            let tooltip = document.getElementById('tooltip');

            if (!tooltip) {
                tooltip = document.createElement('div');
                tooltip.classList.add('v-tooltip', 'hidden');
                tooltip.setAttribute('id', 'tooltip');
                document.body.append(tooltip);
            }

            tooltip.classList.remove('hidden');
            tooltip.innerHTML = content;

            createPopper(el, tooltip, {
                placement: placement,
                strategy: 'fixed',
                modifiers: [
                    {
                        name: 'offset',
                        options: {
                            offset: [0, 4],
                        },
                    },
                ],
            });
        });

        el.addEventListener('mouseleave', function () {
            let tooltip = document.getElementById('tooltip');
            if (tooltip) {
                tooltip.classList.add('hidden');
            }
        });
    },

    unmounted(el, binding, vnode) {
        let tooltip = document.getElementById('tooltip');
        if (tooltip) {
            tooltip.classList.add('hidden');
        }
    }

};
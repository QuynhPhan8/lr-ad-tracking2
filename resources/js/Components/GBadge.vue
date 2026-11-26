<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    color: {
        type: String,
        default: '', //'primary', 'danger', ..., '#123456'
    },

    size: {
        type: String,
        default: 'md', // 'sm', 'lg', 'md'
    },

    // có dấu chấm ở trước hay không
    dotted: {
        type: Boolean,
        default: false,
    },

    outline: {
        type: Boolean,
        default: false,
    },

    dark: {
        type: Boolean,
        default: false,
    },

    plain: {
        type: Boolean,
        default: false,
    }
});

const badgeStyles = computed(() => {
    let isHexColor = /^#[0-9A-F]{6}$/i.test(props.color);
    if (!isHexColor) return '';

    let color = props.color;
    let style = props.outline ? {
        "--tw-ring-color": color,
        backgroundColor: "#fff",
        color: color,
    } : props.plain ? {
        "--tw-ring-color": 'transparent',
        backgroundColor: 'transparent',
        color: color,
    } : props.dark ? {
        "--tw-ring-color": color,
        backgroundColor: color,
        color: '#fff',
    } : {
        "--tw-ring-color": "color-mix(in srgb, " + color  + " 20%, white)",
        backgroundColor: "color-mix(in srgb, " + color  + " 5%, white)",
        color: color,
    };

    return style;
});

const classes = computed(() => {
    let classes = ['rounded-md inline-flex items-center font-medium'];

    let isHexColor = /^#[0-9A-F]{6}$/i.test(props.color);

    if (! isHexColor) {
        if (props.outline) {
            classes.push(getOutlineColorClass());
        } else if (props.dark) {
            classes.push(getDarkColorClass());
        }  else if (props.plain) {
            classes.push(getPlainColorClass());
        } else {
            classes.push(getFlatColorClass())
        }
    }
    // switch (props.size) {
    //     case 'sm':
    //         classes.push('text-xs');
    //         break;
    //     case 'lg':
    //         classes.push('text-base leading-tight');
    //         break;
    //     default:
    //         classes.push('text-sm');
    //         break;
    // }

    if (! props.plain) {
        classes.push('ring-1 ring-inset');

        switch (props.size) {
            case 'sm':
                classes.push('px-1.5 py-0.5');
                break;
            case 'lg':
                classes.push('px-2.5 py-1.5');
                break;
            default:
                classes.push('px-2 py-1');
                break;
        }
    }

    return classes.join(' ');
});

function getFlatColorClass() {
    let classes = '';
    switch(props.color) {
        case 'primary':
            classes = 'bg-primary-100 text-primary-600 ring-primary-500/10';
            break;
        case 'danger':
            classes = 'bg-danger-100 text-danger-600 ring-danger-500/10';
            break;
        case 'warning':
            classes = 'bg-warning-100 text-warning-600 ring-warning-500/10';
            break;
        case 'success':
            classes = 'bg-success-100 text-success-600 ring-success-500/10';
            break;
        case 'info':
            classes = 'bg-info-100 text-info-600 ring-info-500/10';
            break;
        default:
            classes = 'bg-gray-100 text-gray-600 ring-gray-500/10';
            break;
    }

    return classes;
}

function getDarkColorClass() {
    let classes = '';
    switch(props.color) {
        case 'primary':
            classes = 'text-white bg-primary-600 ring-primary-600';
            break;
        case 'danger':
            classes = 'text-white bg-danger-600 ring-danger-600';
            break;
        case 'warning':
            classes = 'text-white bg-warning-600 ring-warning-600';
            break;
        case 'success':
            classes = 'text-white bg-success-600 ring-success-600';
            break;
        case 'info':
            classes = 'text-white bg-info-600 ring-info-600';
            break;
        default:
            classes = 'text-white bg-gray-600 ring-gray-600';
            break;
    }

    return classes;
}

function getOutlineColorClass() {
    let classes = '';
    switch(props.color) {
        case 'primary':
            classes = 'bg-white text-primary-600 ring-primary-600';
            break;
        case 'danger':
            classes = 'bg-white text-danger-600 ring-danger-600';
            break;
        case 'warning':
            classes = 'bg-white text-warning-600 ring-warning-600';
            break;
        case 'success':
            classes = 'bg-white text-success-600 ring-success-600';
            break;
        case 'info':
            classes = 'bg-white text-info-600 ring-info-600';
            break;
        default:
            classes = 'bg-white text-gray-600 ring-gray-600';
            break;
    }

    return classes;
}

function getPlainColorClass() {
    let classes = '';
    switch(props.color) {
        case 'primary':
            classes = 'bg-transparent text-primary-600';
            break;
        case 'danger':
            classes = 'bg-transparent text-danger-600';
            break;
        case 'warning':
            classes = 'bg-transparent text-warning-600';
            break;
        case 'success':
            classes = 'bg-transparent text-success-600';
            break;
        case 'info':
            classes = 'bg-transparent text-info-600';
            break;
        default:
            classes = 'bg-transparent text-gray-600';
            break;
    }

    return classes;
}

</script>

<template>
    <span class="g-badge" :class="classes" :style="badgeStyles">
        <svg v-if="dotted" class="w-1.5 h-1.5 mr-1" fill="currentColor" viewBox="0 0 6 6" aria-hidden="true"><circle cx="3" cy="3" r="3"></circle></svg>
        <slot></slot>
    </span>
</template>

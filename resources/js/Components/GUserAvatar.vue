<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: String,
    image: String,
    size: {
        type: String,
        default: 'md',
    },
    color: {
        type: String,
        default: '',
    },
});

const abbr = computed(() => {
    const parts = props.name.split(' ');

    if (parts.length === 1) {
        return parts[0].charAt(0).toUpperCase();
    }

    return parts[0].charAt(0).toUpperCase() + parts[parts.length - 1].charAt(0).toUpperCase();
});

const colorClass = computed(() => {
    let classes = '';
    switch(props.color) {
        case 'primary':
            classes = 'bg-primary-50 text-slate-500';
            break;
        case 'danger':
            classes = 'bg-danger-50 text-slate-500';
            break;
        case 'warning':
            classes = 'bg-warning-50 text-slate-500';
            break;
        case 'success':
            classes = 'bg-success-50 text-slate-500';
            break;
        case 'info':
            classes = 'bg-info-50 text-slate-500';
            break;
        default:
            classes = 'bg-indigo-50 text-slate-500';
            break;
    }

    return classes;
});

const sizeClass = computed(() => {
    let classes = '';
    switch(props.size) {
        case 'sm':
            classes = 'w-6 h-6 text-[12px]';
            break;
        case 'md':
            classes = 'w-8 h-8';
            break;
        case 'lg':
            classes = 'w-10 h-10 text-[18px]';
            break;
        case 'xl':
            classes = 'w-20 h-20 text-[30px]';
            break;
        default:
            classes = 'w-8 h-8';
            break;
    }

    return classes;
});

</script>

<template>
    <figure v-tooltip="name">
        <img v-if="image" class="avatar inline-block" :class="sizeClass" :src="image" />
        <span v-else class="rounded-full flex items-center justify-center font-medium ring-2 ring-white"
            :class="[colorClass, sizeClass]">
            {{ abbr }}
        </span>
    </figure>
</template>

<style scoped>

</style>
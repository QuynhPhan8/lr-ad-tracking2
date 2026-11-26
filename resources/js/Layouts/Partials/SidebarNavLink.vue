<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    active: Boolean,
    isNormal: Boolean,
    level: Number,
});

const classes = computed(() => {
    let classes = 'sidebar-menu__link flex items-center p-3 font-semibold leading-5 rounded-lg';

    classes += ' is-level-' + props.level;

    if (props.active) {
        classes += ' active';
    }

    if (props.level > 0) {
        classes += ' pl-8';
    }

    return classes;
});
</script>

<template>
    <a v-if="props.isNormal" :href="href" :class="classes">
        <slot></slot>
    </a>
    <Link v-else :href="href" :class="classes">
        <slot></slot>
    </Link>
</template>

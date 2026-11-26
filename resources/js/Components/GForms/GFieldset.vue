<script setup>
import { ref, computed } from 'vue';

defineProps({
    legend: String,
    innerClass: {
        type: String,
        default: 'space-y-3',
    },
});

</script>

<template>
    <fieldset class="p-4 pt-0 rounded-md border border-surface-200 bg-surface-0 text-surface-700">
        <legend class="font-semibold leading-none p-0 mb-1.5 rounded-md text-surface-700 bg-surface-0 transition-none" v-if="legend">
            <span class="flex items-center justify-center leading-none py-2 px-3">{{ legend }}</span>
        </legend>
        <div :class="innerClass">
            <slot></slot>
        </div>
    </fieldset>
</template>
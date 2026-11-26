<script setup>
import {ref} from 'vue';
import { nanoid } from 'nanoid';

import GDropdown from '@/Components/GDropdown.vue';

const props = defineProps({
    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },
});

defineExpose({
    id: props.id,
});

</script>

<template>
    <GDropdown
        :id="id"
        align="right"
        class="table-actions-dropdown text-right"
        content-classes="text-left"
        trigger-class="button md:border-none md:bg-transparent focus:ring-0 md:rounded-full hover:md:bg-indigo-100 md:p-1"
    >
        <template #trigger>
            <span class="md:hidden">{{ __('table.actions') }}</span>
            <svg class="hidden md:inline-block w-6 h-6 " xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg>
        </template>
        <template #content>
            <slot></slot>
        </template>
    </GDropdown>
</template>
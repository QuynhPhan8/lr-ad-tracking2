<script setup>
import { ref, computed } from 'vue';
import GDropdown from '@/Components/GDropdown.vue';
import GDropdownLink from '@/Components/GDropdownLink.vue';

const props = defineProps({
    columns: {
        type: Array,
        default: []
    },
    sort: {
        type: String,
        default: ''
    }
});

const sorts = computed(() => {
    return props.columns.filter(x => x.sortable);
});

</script>

<template>
    <GDropdown v-if="sorts.length" hide-icon align="left" width="w-64" class="table-actions-dropdown" triggerClass="button dropdown-toggle icon-only">
        <template #trigger>
            <span v-tooltip :aria-label="__('Sắp xếp')"><i class="bi bi-arrow-down-up"></i></span>
        </template>
        <template #content>
            <div class="max-h-52 overflow-y-auto">
                <template v-for="item in sorts" :key="item.name">
                    <GDropdownLink as="button" :class="{'font-bold' : sort == item.name}" @click.prevent="$emit('doSort', item.name)">{{ item.label }} {{ __('tăng dần') }}</GDropdownLink>
                    <GDropdownLink as="button" :class="{'font-bold' : sort == `-${item.name}`}" @click.prevent="$emit('doSort', `-${item.name}`)">{{ item.label }} {{ __('giảm dần') }}</GDropdownLink>
                </template>
                <slot></slot>
            </div>
        </template>
    </GDropdown>
</template>
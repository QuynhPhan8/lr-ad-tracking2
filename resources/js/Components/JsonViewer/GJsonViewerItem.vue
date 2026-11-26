<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    item: {
        type: [Array, Object],
    },
    level: {
        type: Number,
        default: 0,
    },
    expandAll: {
        type: Boolean,
        default: false,
    },
});

function propsCount(item) {
    if (typeof item === 'object' && item !== null) {
        if (Array.isArray(item)) {
            return '[' + item.length + ']';
        } else {
            return '{' + Object.keys(item).length + '}';
        }
    }

    return '';
}

</script>

<template>
    <template v-for="(value, key) in item">
        <details :data-level="level" class="ml-8" v-if="typeof value === 'object' && value !== null" :open="expandAll">
            <summary>{{ key }} {{ propsCount(value) }}</summary>
            <GJsonViewerItem :item="value" :expand-all="expandAll" :level="level + 1" />
        </details>
        <p class="ml-8" v-else><span class="text-amber-600">{{ key }}</span> : <span>{{ value }}</span></p>
    </template>
</template>
<script setup>
import { ref, computed } from 'vue';
import GJsonViewerItem from './GJsonViewerItem.vue';

const props = defineProps({
    data: Object,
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
    <div class="font-mono space-y-2 json-viewer">
        <template v-for="(value, key) in data">
            <details :data-level="level" class="space-y-2" v-if="typeof value === 'object' && value !== null" open>
                <summary>{{ key }} {{ propsCount(value) }}</summary>
                <GJsonViewerItem :item="value" :expand-all="expandAll" :level="level + 1" />
            </details>
            <p v-else><span class="text-amber-600">{{ key }}</span> : {{ value }}</p>
        </template>
    </div>
</template>

<style>
    .json-viewer summary { font-weight: 600; }
    .json-viewer [data-level="0"] summary { color: #155e75 }
    .json-viewer [data-level="1"] summary { color: #047857 }
    .json-viewer [data-level="2"] summary { color: #0369a1 }
    .json-viewer [data-level="3"] summary { color: #4f46e5 }
    .json-viewer [data-level="4"] summary { color: #155e75 }
    .json-viewer [data-level="5"] summary { color: #047857 }
</style>
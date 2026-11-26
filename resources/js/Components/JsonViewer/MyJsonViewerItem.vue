<template>
    <div class="json-view-item">
        <!-- Handle Objects and Arrays-->
        <div v-if="data.type === 'object' || data.type === 'array'">

            <div
                :aria-expanded="open ? 'true' : 'false'"
                class="flex items-center space-x-1 px-1 pl-4 font-semibold cursor-pointer"
                @click.stop="toggleOpen"
                v-if="!(data.type == 'object' && data.length == 1 && data.children[0].type == 'value' && data.parentType == 'array')"
            >
                <span v-if="!open">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/> </svg>
                </span>
                <span v-else>
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                </span>
                <span>{{ data.key }}: </span>
                <span class="text-gray-400 font-normal select-none">{{ lengthString }}</span>
            </div>
            <MyJsonViewerItem
                v-for="child in data.children"
                :data="child"
                v-show="open"
                :maxDepth="maxDepth"
            />
        </div>
        <!-- Handle Leaf Values -->
        <div v-if="data.type === 'value'" class="px-1 space-x-1">
            <span class="pl-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-dot" viewBox="0 0 16 16"> <path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/> </svg> <span>{{ data.key }}:</span>
            </span>
            <span :style="getValueStyle(data.value)">{{ data.value }}</span>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, } from 'vue';

const props = defineProps({
    data: {
        required: true,
        type: Object,
    },
    maxDepth: {
        type: Number,
        required: false,
        default: 1,
    },
});


const open = ref(true);

const toggleOpen = () => {
    open.value = !open.value;
};

const getValueStyle = (value) => {
    const type = typeof value;
    switch (type) {
        case 'string':
            return { color: 'var(--vjc-string-color)' };
        case 'number':
            return { color: 'var(--vjc-number-color)' };
        case 'boolean':
            return { color: (value ? 'var(--vjc-boolean-color-true)' : 'var(--vjc-boolean-color-false)') };
        case 'object':
            return { color: 'var(--vjc-null-color)' };
        case 'undefined':
            return { color: 'var(--vjc-null-color)' };
        default:
            return { color: 'var(--vjc-valueKey-color)' };
    }
};

const lengthString = computed(() => {
    if (props.data.type === 'array') {
        let text = props.data.length === 1
            ? props.data.length + ' item'
            : props.data.length + ' items';
        return `(${text})`
    }

    return '';
    // return props.data.length === 1
    //     ? props.data.length + ' property'
    //     : props.data.length + ' properties';

});
</script>
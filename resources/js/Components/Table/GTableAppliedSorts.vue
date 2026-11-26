<script setup>
import { ref, computed } from 'vue';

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

let dataSort = ref(props.sort);

const appliedSorts = computed(() => {
    if (!dataSort.value) return [];

    let isDesc = dataSort.value.startsWith('-');
    let sortBy = isDesc ? dataSort.value.substring(1) : dataSort.value;
    let column = props.columns.find((x) => x.name == sortBy);

    if (!column) {
        return []
    };

    return [ { label: column.label, name: column.name, isDesc } ];
});

</script>

<template>
    <div v-if="appliedSorts.length > 0" class="flex flex-wrap gap-2">
        <div class="rounded-md items-center bg-amber-50 ring-amber-600/10 text-amber-700 text-[13px] ring-1 ring-inset px-2 py-0.5" v-for="(item, index) in appliedSorts" :key="item.name">
            <i class="bi bi-arrow-down-up"></i> <span class="font-medium">{{ item.label }} </span> <span v-if="item.isDesc">{{ __('giảm dần') }}</span><span v-else>{{ __('tăng dần') }}</span>
            <button type="button" class="ml-2 font-bold" @click="$emit('removeSort', item.name)">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>
</template>
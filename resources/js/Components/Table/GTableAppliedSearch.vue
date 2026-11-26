<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    search: {
        type: String,
        default: ''
    }
});

const appliedSearch = props.search;

</script>

<template>
    <div v-if="appliedSearch" class="flex flex-wrap gap-2">
        <div v-tooltip="appliedSearch"
            class="rounded-md relative pr-6 truncate max-w-72 items-center bg-sky-50 ring-sky-600/10 text-sky-700 text-[13px] ring-1 ring-inset px-2 py-0.5"
        >
            <i class="bi bi-search"></i> <span class="font-medium">{{ __('Tìm kiếm' )}}: </span> {{ appliedSearch }}
            <button type="button" class="ml-2 font-bold absolute right-1" @click="$emit('removeSearch')">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>
</template>
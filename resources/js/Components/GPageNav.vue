<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    items: {
        type: Array,
        required: true
    },
});
</script>

<template>
    <div class="flex flex-col">
        <nav class="fi-tabs flex max-w-full gap-x-1 overflow-x-auto mx-auto rounded-xl bg-white p-1 shadow-sm ring-1 ring-gray-950/5">
            <template v-for="item in items">
                <span class="tab-item is-active" v-if="item.active">{{ item.text }}</span>
                <Link v-else
                    :href="item.href"
                    class="tab-item"
                >{{ item.text }}</Link>
            </template>

        </nav>
    </div>
</template>

<style>
    .tab-item {
        @apply flex items-center gap-x-2 rounded-lg px-3 py-2 font-medium outline-none transition duration-75 text-gray-600 hover:bg-gray-100;

        &.is-active {
            @apply bg-gray-100 text-amber-700;
        }
    }
</style>
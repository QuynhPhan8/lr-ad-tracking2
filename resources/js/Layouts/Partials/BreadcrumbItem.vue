<script setup>
import { ref, computed } from 'vue';

defineProps({
    item: [Object, Array]
})

</script>

<template>
    <template v-if="Array.isArray(item)">
       <template v-for="(subItem, index) in item">
            <span class="text-slate-400" v-if="index > 0">, </span>
            <Link v-if="subItem.url" :href="subItem.url" class="ml-2 inline-flex items-center font-semibold text-slate-400">
                {{ subItem.title }}
            </Link>
            <span v-else class="ml-2 inline-flex items-center text-gray-600">{{ subItem.title }}</span>
       </template>
    </template>
    <template v-else>
        <Link v-if="item.url" :href="item.url" class="ml-2 inline-flex items-center font-semibold text-slate-400">
            {{ item.title }}
        </Link>
        <span v-else class="ml-2 inline-flex items-center text-gray-600">{{ item.title }}</span>
    </template>
</template>
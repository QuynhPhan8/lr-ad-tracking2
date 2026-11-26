<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        default: [],
    }
});

</script>

<template>
    <div class="table-quick-links" v-if="links.length">
        <Link v-for="(link, index) in links" :key="index" :href="link.url" :class="{ 'active': link.active }">{{ link.text }}</Link>
    </div>
</template>
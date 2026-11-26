<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    title: String,
    breadcrumb: Array,
    mainClass: String,
    contentClass: String,
    hasSidebar: Boolean,
});

</script>

<template>
    <AppLayout type="admin" :title="title" :breadcrumb="breadcrumb" :main-class="mainClass" :content-class="contentClass" :has-sidebar="hasSidebar">
        <slot />
    </AppLayout>
</template>

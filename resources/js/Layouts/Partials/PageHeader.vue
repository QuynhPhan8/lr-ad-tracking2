<script setup>
    import { computed } from 'vue';
    import Breadcrumb from './Breadcrumb.vue';

    const props = defineProps({
        title: String,
        breadcrumb: Array,
        type: {
            type: String,
            default: 'backend', // 'backend', 'admin'
        }
    });

    const home = computed(() => {
        return props.type == 'backend' ? 'backend.index' : 'admin.index';
    })

</script>

<template>
    <header class="mb-6">
        <h1 class="font-semibold text-xl text-gray-600 leading-tight">
            {{ title }}
        </h1>
        <Breadcrumb :links="breadcrumb" :home="home" :type="type" />
    </header>
</template>
<script setup>
import { ref } from 'vue';
import GPageNav from '@/Components/GPageNav.vue';

const props = defineProps({
    item: {
        type: Object
    },
    active: {
        type: String,
        default: 'donhang'
    }
});

const items = ref([
    {
        text: 'Đơn hàng',
        href: route('backend.donhang.index'),
        active: props.active == 'donhang'
    },
    {
        text: 'Đơn hàng nháp',
        href: route('backend.donhang.draft'),
        active: props.active == 'draft'
    },
]);

</script>

<template>
    <GPageNav :items="items"></GPageNav>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import WidgetPostCount from './Partials/WidgetPostCount.vue';
import RecentPosts from './Partials/RecentPosts.vue';
import ShowDonHang from '../Order/ShowDonHang.vue';

const props = defineProps([
    'postCount',
    'recentPosts',
    'recentPostsColumns',
]);

</script>

<template>
    <AppLayout :title="__('Tổng quan')">

        <div class="grid md:grid-cols-2 gap-4">
           <ShowDonHang/>
        </div>
    </AppLayout>
</template>

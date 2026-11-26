<script setup>
import { onMounted, ref } from 'vue';
import AppHeader from '@/Layouts/Partials/AppHeader.vue';
import AppSidebar from '@/Layouts/Partials/AppSidebar.vue';
import PageHeader from '@/Layouts/Partials/PageHeader.vue';
import AppToast from '@/Components/AppToast.vue';

defineProps({
    title: String,
    breadcrumb: Array,
});

onMounted(() => {
    const toggleSidebarBtn = document.querySelector('.toggle-sidebar-btn');
    if (toggleSidebarBtn) {
        toggleSidebarBtn.addEventListener('click', function(e) {
            document.body.classList.toggle('toggle-sidebar');
        });
    }
});
</script>

<template>
    <div class="min-h-screen">
        <Head :title="title" />

        <AppHeader home="backend.index" />
        <AppSidebar v-if="$page.props.backend_menu_position === 'left'" />

        <main class="p-6" id="main">
            <!-- <div class="alert block is-info mb-6" v-if="$page.props.auth.user.isImpersonating">
                You are currently logged in as <strong>{{ $page.props.auth.user.name }}.</strong>
                <Link :href="route('impersonate.leave')"> Return to your account</Link>
            </div> -->

            <!-- Page Heading -->
            <slot name="header">
                <PageHeader type="backend" :title="title" :breadcrumb="breadcrumb"></PageHeader>
            </slot>

            <!-- Page Content -->
            <AppToast />
            <slot />
        </main>
    </div>
</template>

<script setup>
import { onMounted, computed } from 'vue';
import AppHeader from '@/Layouts/Partials/AppHeader.vue';
import AppSidebar from '@/Layouts/Partials/AppSidebar.vue';
import PageHeader from '@/Layouts/Partials/PageHeader.vue';
import AppToast from '@/Components/AppToast.vue';

const props = defineProps({
    type: {
        type: String, // 'backend', 'admin'
        default: 'backend',
    },
    title: String,
    breadcrumb: Array,
    mainClass: String,
    contentClass: String,
    hasSidebar: Boolean,
});

const homePage = computed(() => {
    return props.type === 'admin' ? 'admin.index' : 'backend.index';
});

onMounted(() => {
    const toggleSidebarBtn = document.querySelectorAll('.toggle-sidebar-btn');
    if (toggleSidebarBtn) {
        toggleSidebarBtn.forEach(function(elem) {
            elem.addEventListener('click', function(e) {
                document.body.classList.toggle('toggle-sidebar');
            });
        });
    }
});
</script>

<template>
    <div class="min-h-screen" :class="{ 'has-sidebar': hasSidebar }">
        <Head :title="title" />

        <AppHeader :home="homePage" :has-sidebar="hasSidebar" />
        <AppSidebar />

        <main :class="mainClass" id="main" class="mx-auto">
            <div class="container mx-auto p-4 lg:p-6">
                <!-- <div class="alert block is-info mb-6" v-if="$page.props.auth.user.isImpersonating">
                    You are currently logged in as <strong>{{ $page.props.auth.user.name }}.</strong>
                    <Link :href="route('impersonate.leave')"> Return to your account</Link>
                </div> -->

                <!-- Page Heading -->
                <slot name="header">
                    <PageHeader :type="type" :title="title" :breadcrumb="breadcrumb"></PageHeader>
                </slot>

                <!-- Page Content -->
                <AppToast />
                <section :class="contentClass">
                    <slot />
                </section>

            </div> <!-- /.container -->
        </main>
    </div>
</template>

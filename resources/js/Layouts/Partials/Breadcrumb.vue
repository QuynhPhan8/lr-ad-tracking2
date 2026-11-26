<script setup>
    import { Link } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import BreadcrumbItem from './BreadcrumbItem.vue';

    const props = defineProps({
        home: {
            type: String,
            default: 'frontend.index'
        },
        type: {
            type: String,
            default: 'frontend', //frontend, admin
        },
        links: {
            type: Array,
            default: [],
        }
    });

    const homeText = computed(() => {
        const text = {
            'default': __('Trang chủ'),
            'frontend': __('Trang chủ'),
            'admin': __('Tổng quan')
        };
        return text[props.type] || text['default'];
    });

</script>

<template>
    <nav class="flex py-2" aria-label="Breadcrumb" v-if="links.length > 0">
        <ol class="inline-flex items-center space-x-2 flex-wrap">
            <!-- Home -->
            <li class="inline-flex items-center">
                <Link :href="route(home)" class="inline-flex items-center font-semibold text-slate-400">{{ homeText }}</Link>
            </li>

            <li v-for="(item, index) in links"
                :key="index"
                class="flex items-center"
                :class="{ 'active' : index == (links.length - 1) }"
            >
                <i class="bi bi-chevron-right"></i>

                <BreadcrumbItem :item="item" />
            </li>
        </ol>
    </nav>
</template>



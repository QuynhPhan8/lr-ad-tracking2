<script setup>

const props = defineProps({
    'links': {
        type: Array,
        default: []
    },
    'firstPageUrl': {
        type: String,
        default: ''
    },
    'lastPageUrl': {
        type: String,
        default: ''
    },
    currentPage: {
        type: Number,
        default: 1
    },
    totalPages: {
        type: Number,
        default: 1
    },
});

</script>

<template>
    <nav aria-label="Page navigation" v-if="totalPages > 1">
        <ul class="inline-flex -space-x-px">
            <li>
                <Link :href="firstPageUrl" :title="__('table.label.first')"
                    class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700"><i class="bi bi-chevron-bar-left"></i></Link>
            </li>
            <li v-for="(link, index) in links" :key="index">

                <!-- Previous Page -->
                <Link v-if="index === 0" :href="link.url ?? '#'"
                    :title="__('table.label.prev')"
                    :class="{'pointer-events-none': !link.url, 'text-gray-200': !link.url, 'text-gray-500': link.url}"
                    class="flex items-center justify-center px-3 h-8 ms-0 leading-tight border border-e-0 border-gray-300 hover:bg-gray-100 hover:text-gray-700">
                    <i class="bi bi-chevron-left"></i>
                </Link>

                <!-- Number page -->
                <Link v-else-if="index < links.length - 1" :href="link.url"
                    :class="{'pointer-events-none' : link.active, 'bg-gray-100' : link.active}"
                    class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 border border-e-0 border-gray-300 hover:bg-gray-100 hover:text-gray-700">
                    <span>{{ link.label }}</span>
                </Link>

                <!-- Next Page -->
                <Link v-else :href="link.url ?? '#'"
                    :title="__('table.label.next')"
                    :class="{'pointer-events-none': !link.url, 'text-gray-200': !link.url, 'text-gray-500': link.url}"
                    class="flex items-center justify-center px-3 h-8 ms-0 leading-tight  border border-e-0 border-gray-300 hover:bg-gray-100 hover:text-gray-700">
                    <i class="bi bi-chevron-right"></i>
                </Link>
            </li>
            <li>
                <Link :href="lastPageUrl" :title="__('table.label.last')"
                    class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700"><i class="bi bi-chevron-bar-right"></i></Link>
            </li>
        </ul>
    </nav>
</template>
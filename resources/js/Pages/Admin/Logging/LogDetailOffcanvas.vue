<script setup>
import { ref, computed } from 'vue';
import GOffcanvas from '@/Components/GOffcanvas.vue';
import GDivider from '@/Components/GDivider.vue';
import GJsonViewer from '@/Components/JsonViewer/GJsonViewer.vue';

defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    item: {
        type: Object,
    }
});

defineEmits(['close']);

</script>

<template>
    <GOffcanvas :open="open" @close="$emit('close')" extra-class="lg:w-2/5 2xl:w-1/3">
        <template #header>
            <h3 class="offcanvas-header">{{ __('Chi tiết') }}</h3>
            <GDivider padding="py-6" />
        </template>
        <template #content>
            <template v-if="item">
                <div class="px-6 space-y-3">
                    <p><b>Log ID: </b>#{{ item.id }}</p>
                    <p><b>Đối tượng: </b>{{ item.model_type }} #{{ item.model_id }}</p>
                    <p><b>Tên đối tượng: </b>{{ item.model_name }}</p>
                    <p><b>Người thực hiện: </b>{{ item.user_name }}</p>
                    <p><b>Hành động: </b><span v-html="item.description"></span></p>
                    <p><b>Thực hiện lúc: </b>{{ item.created_at }}</p>
                    <p v-show="item.properties"><b>Thông tin chi tiết</b></p>
                    <GJsonViewer class="pl-4" :data="item.properties" expand-all />
                </div>
            </template>
        </template>
    </GOffcanvas>
</template>
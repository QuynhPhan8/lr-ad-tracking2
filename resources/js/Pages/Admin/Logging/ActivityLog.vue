<script setup>
import AppLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

import { GTable } from '@/Components/Table/table';
import GOffcanvas from '@/Components/GOffcanvas.vue';
import GDivider from '@/Components/GDivider.vue';
import GJsonViewer from '@/Components/JsonViewer/GJsonViewer.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'isIndex',
    'activityName',
]);

const title = props.isIndex ? __('Log hoạt động') : __('Lịch sử') + ` ${props.activityName}`;
const breadcrumb = [];

if (!props.isIndex) { // trang lịch sử
    breadcrumb.push({
        url: route('admin.activity-log.index'),
        title: __('Log hoạt động')
    })
}

breadcrumb.push({ title: title })

let mainTable = ref({});

const offcanvas = ref(null);
const detail = ref(null);
const detailLoading = ref(false);

function showDetail(id) {
    detailLoading.value = true;
    axios.get(route('admin.activity-log.detail', id)).then((res) => {
        detail.value = res.data;
        detailLoading.value = false;
    });
    offcanvas.value.show();
}

function reload() {
    router.reload({ only: ['tableData'] });
}

</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb">

        <GCard>
            <template #title>{{ title }}</template>

            <!---------- Table ---------->
            <GTable ref="mainTable" id="table-data" v-bind="{ ...tableOptions, ...tableData }" :has-actions="false">
                <template #toolbarRight>
                    <button class="button is-primary" @click="reload"><i class="bi bi-arrow-clockwise"></i> {{ __('Tải lại') }}</button>
                </template>

                <template #cell-event="{ row }">
                    <span :class="'is-event-' + row.event">{{ row.event }}</span>
                </template>

                <template #cell-subject_type="{ row }">
                    <span>{{ row.subject_type }} - {{ row.subject_id }}</span>
                </template>

                <template #cell-description="{ row }">
                    <div v-html="row.description"></div>
                    <div class="float-button">
                        <a href="#" class="button is-sm" @click.prevent="showDetail(row.id)">{{ __('Chi tiết') }}</a>
                        <Link v-if="isIndex" :href="route('admin.activity-log.history', row.id)" class="ml-2 button is-sm">{{ __('Lịch sử') }}</Link>
                    </div>
                </template>
            </GTable>
        </GCard>

        <!-- Details -->
        <GOffcanvas ref="offcanvas" :is-loading="detailLoading" extra-class="lg:w-2/5 2xl:w-1/3">
            <template #header>{{ __('Chi tiết') }} #{{ detail?.id }}</template>
            <template #content>
                <template v-if="detail">
                    <div class="detail-section space-y-3 text-gray-700">
                        <div><b>{{ __('Hoạt động') }}:</b> <span class="inline" v-html="detail.description"></span></div>
                        <div><b>{{ __('Người tạo') }}:</b> {{ detail.causer }}</div>
                        <div><b>{{ __('Đối tượng') }}:</b> {{ detail.subject_type }}</div>
                        <div><b>Event:</b> <span :class="'is-event-' + detail.event">{{ detail.event }}</span></div>
                        <div><b>{{ __('Ngày log') }}:</b> {{ detail.created_at }}</div>
                        <div><b>{{ __('Nội dung') }}:</b></div>

                        <GJsonViewer :data="detail.properties" />
                    </div>
                </template>
            </template>
        </GOffcanvas>
    </AppLayout>
</template>

<style>
    .is-event-created { color: #047857 }
    .is-event-updated { color: #3b82f6 }
    .is-event-restored { color: #0891b2}
    .is-event-deleted { color: #ef4444 }
    .is-event-attached { color: #059669 }
    .is-event-detached { color: #d97706 }
</style>
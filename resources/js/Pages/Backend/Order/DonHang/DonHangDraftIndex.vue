<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import DonHangPreview from './DonHangPreview.vue';
import DonHangNav from './Partials/DonHangNav.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'resourceName',
    'routes',
    'role',
    'doiTac',
    'tinhTrangDon',
]);

const title = props.pageTitle;
const mainTable = ref(null);

const previewOffcanvas = ref(null);
const previewItem = ref(null);
const previewOpen = ref(false);

function preview(item) {
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            previewItem.value = response.data;
            previewOpen.value = true;
        });
}

function truncate(text) {
    const maxLength = 20; // Độ dài tối đa
    return text && text.length > maxLength
        ? text.substring(0, maxLength) + "..."
        : text;
}

</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb">
        <DonHangNav active="draft" :item="draft" class="mb-4" />

        <GCard>
            <template #title>{{ tableTitle }}</template>
            <GTable id="table-data" class="table-don-hang" ref="mainTable" v-bind="{ ...tableOptions, ...tableData }">

                <template #toolbarRight>
                    <!-- <a v-if="role === 'admin'" class="button is-secondary" :href="route('backend.donhang.export')">
                        {{ __('Xuất Excel') }}
                    </a> -->
                    <Link :href="route(props.routes.create)" class="button is-primary">
                    {{ __('table.add_new') }}
                    </Link>
                </template>

                <template v-slot:cell-so_van_don_noi_bo="{ row }">
                    <Link :href="route(routes.edit, row.id)" class="pe-1">
                    {{ row.so_van_don_noi_bo }}
                    </Link>
                    <button class="button is-sm float-button" @click="preview(row)" :class="{ '!hidden': row.trashed }">
                        <i class='bi bi-pencil-square'></i>
                    </button>
                </template>

                <template v-slot:cell-so_van_don_chuyen_tiep="{ row }">
                    <span v-tooltip :aria-label="row.so_van_don_chuyen_tiep">
                        {{ truncate(row.so_van_don_chuyen_tiep) }}
                    </span>
                </template>

                <template v-slot:cell-ma_noi_dia="{ row }">
                    <span v-tooltip :aria-label="row.ma_noi_dia">
                        {{ truncate(row.ma_noi_dia) }}
                    </span>
                </template>

                <template v-slot:cell-ten_mat_hang="{ row }">
                    <span v-tooltip :aria-label="row.ten_mat_hang">
                        {{ truncate(row.ten_mat_hang) }}
                    </span>
                </template>

                <template v-slot:cell-ghi_chu="{ row }">
                    <span v-tooltip :aria-label="row.ghi_chu">
                        {{ truncate(row.ghi_chu) }}
                    </span>
                </template>

                <template v-slot:cell-ten_nguoi_gui="{ row }">
                    <span v-tooltip :aria-label="row.ten_nguoi_gui">
                        {{ truncate(row.ten_nguoi_gui) }}
                    </span>
                </template>

                <template v-slot:cell-ten_nguoi_nhan="{ row }">
                    <span v-tooltip :aria-label="row.ten_nguoi_nhan">
                        {{ truncate(row.ten_nguoi_nhan) }}
                    </span>
                </template>

                <template v-slot:cell-tinh_trang_hien_tai="{ row }">
                    <span v-tooltip :aria-label="row.tinh_trang_hien_tai">
                        {{ truncate(row.tinh_trang_hien_tai) }}
                    </span>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit v-if="!row.trashed" :href="route(routes.edit, row.id)" />
                    <GTableActionDelete v-if="!row.trashed && role === 'admin'" :record="row"
                        :record-label="resourceName" :action-url="route(routes.delete, row.id)"
                        title-attribute="so_van_don_noi_bo" />
                </template>
            </GTable>

            <DonHangPreview ref="previewOffcanvas" :open="previewOpen" :item="previewItem" :doi-tac="doiTac"
                :tinh-trang-don="tinhTrangDon" :role="role" @close="previewOpen = !previewOpen" />
        </GCard>
    </AppLayout>
</template>
<style scoped>
 /*---------- scope: chỉ áp dụng cho trang này ---------- */
 .table-don-hang :deep(.table-footer-row.is-sum .table-footer-cell) {
     color: red
 }

 /* .table-don-hang :deep(.table-footer-row.is-avg .table-footer-cell) { color: #15803d }
    .table-don-hang :deep(.table-footer-row.is-max .table-footer-cell) { color: #6d28d9 }
    .table-don-hang :deep(.table-footer-row.is-min .table-footer-cell) { color: #b45309 } */
</style>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import DonHangPreview from './DonHangPreview.vue';
import GTableActionRestore from '@/Components/Table/GTableActionRestore.vue';
import GTableActionForceDelete from '@/Components/Table/GTableActionForceDelete.vue';
import DonHangNav from './Partials/DonHangNav.vue';
import ConfirmDialog from '@/helpers/confirm-dialog';
import { computed } from 'vue';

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
            previewOffcanvas.value?.reset();
        });
}

function truncate(text) {
    const maxLength = 20; // Độ dài tối đa
    return text && text.length > maxLength
        ? text.substring(0, maxLength) + "..."
        : text;
}

async function lockedDonHang(item) {
    let isLocked = item.locked;
    const dialog = new ConfirmDialog({
        questionText: __('Bạn có chắc muốn thay đổi trạng thái của đơn hàng <b>:name</b>?', { name: item.so_van_don_noi_bo }),
        questionTitle: item.locked ? __('Mở khóa') : __('Khóa đơn hàng')
    });
    const confirmOk = await dialog.confirm();
    if (confirmOk) {
        mainTable.value.setLoadingState(true);
        let url = isLocked ?
            route('backend.donhang.open_lock', item.id) :
            route('backend.donhang.lock', item.id);
        let data = { id: item.id, index: 'index' };
        axios({
            method: 'get',
            url: url,
            params: data
        }).then((res) => {
            item.locked = !isLocked;
            ToastSuccess(res.data.message);
        })
            .catch(function (error) {
                ToastError(error.response.data.message);
            })
            .finally(function () {
                mainTable.value.setLoadingState(false);
            });
    }
}

const createRoute = computed(() => {
    return props.role?.includes('dai-ly')
        ? props.routes.createDHDL
        : props.routes.create
})

const editRoute = computed(() => {
    return props.role?.includes('dai-ly')
        ? props.routes.editDHDL
        : props.routes.edit
})
</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb">
        <!-- <DonHangNav active="donhang" :item="donhang" class="mb-4" /> -->

        <GCard>
            <template #title>{{ tableTitle }}</template>
            <GTable id="table-data" class="table-don-hang" ref="mainTable" v-bind="{ ...tableOptions, ...tableData }">

                <template #toolbarRight>
                    <a v-if="role === 'admin'" class="button is-secondary" :href="route('backend.donhang.export')">
                        {{ __('Xuất Excel') }}
                    </a>
                    <Link :href="route(createRoute)" class="button is-primary">
                        {{ __('table.add_new') }}
                    </Link>
                </template>

                <template v-slot:cell-so_van_don_noi_bo="{ row }">
                    <Link :href="row.locked ? route(routes.view_lock, row.id) : route(editRoute, row.id)"
                        class="pe-1 ps-1">
                        {{ row.so_van_don_noi_bo }}
                    </Link>
                    <img v-if="row.can_xuat_don > 0" src="/assets/img/vat.png" class="w-5 h-5 object-contain inline-block pr-1"
                        v-tooltip="'Đã xuất VAT'" />
                    <i v-if="row.nguon_khach_hang_icon" :class="row.nguon_khach_hang_icon"
                    v-tooltip="row.nguon_khach_hang_label"></i>
                    <i v-if="row.locked" class="bi bi-lock-fill text-warning-500 pl-1"></i>
                    <button v-else class="button is-sm float-button" @click="preview(row)"
                        :class="{ '!hidden': row.trashed }">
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
                    <button v-if="!row.trashed && role === 'admin'" type="button" v-tooltip
                        :aria-label="row.locked ? __('Mở khóa') : __('Khóa đơn hàng')"
                        @click.prevent="lockedDonHang(row)">
                        <i v-if="row.locked" class="bi bi-unlock text-success-500"></i>
                        <i v-else class="bi bi-lock text-warning-500"></i>
                    </button>

                    <GTableLinkEdit v-if="!row.trashed"
                        :href="row.locked ? route(routes.view_lock, row.id) : route(editRoute, row.id)" />
                    <GTableActionDelete v-if="!row.trashed && role === 'admin'" :record="row"
                        :record-label="resourceName" :action-url="route(routes.delete, row.id)"
                        title-attribute="so_van_don_noi_bo" />

                    <GTableActionRestore v-if="row.trashed && role === 'admin' && !row.locked" :confirm-item="row.title"
                        :confirm-title="resourceName" :action-url="route(routes.restore, row.id)"
                        title-attribute="title" />
                    <GTableActionForceDelete v-if="row.trashed && role === 'admin' && !row.locked"
                        :confirm-item="row.title" :confirm-title="resourceName"
                        :action-url="route(routes.delete, row.id)" title-attribute="title" />
                </template>
            </GTable>
            <DonHangPreview v-if="role != 'dai-ly'" ref="previewOffcanvas" :open="previewOpen" :item="previewItem"
                :doi-tac="doiTac" :tinh-trang-don="tinhTrangDon" :role="role" @close="previewOpen = !previewOpen" />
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
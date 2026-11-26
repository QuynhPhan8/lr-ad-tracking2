<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput, GNumberInput, GSelect } from '@/Components/GForms/form';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
    'phuongThucs',
]);

const title = props.pageTitle;

const breadcrumb = [
    { title: title },
];

const formDialog = ref(null);
const formMode = ref('create');

const dieuKienDacBiet = [
    {
        ma_dieu_kien: 'giam_doc_gioi_thieu',
        ten: 'Giám đốc giới thiệu',
    },
    {
        ma_dieu_kien: 'don_giam_gia',
        ten: 'Đơn hàng giảm giá',
    },
    {
        ma_dieu_kien: 'don_hang_lo',
        ten: 'Đơn hàng bị lỗ',
    },
];

// Khởi tạo form dịch vụ
const newItem = () => ({
    id: 0,
    ten: '',
    chi_nhanh: null,
    phuong_thuc_van_chuyen: null,
    gia_tri_tinh: 0,

    phanTrams: dieuKienDacBiet.map(item => ({
        id: null,
        loai: 'dac_biet',
        ma_dieu_kien: item.ma_dieu_kien,
        phan_tram: 0,
    })),
});

const form = useForm(newItem());

const phanTramCanNang = computed(() =>
    form.phanTrams.filter(item => item.loai === 'can_nang')
);

const phanTramDacBiet = computed(() =>
    dieuKienDacBiet.map(dieuKien => ({
        ...dieuKien,
        config: form.phanTrams.find(item =>
            item.loai === 'dac_biet'
            && item.ma_dieu_kien === dieuKien.ma_dieu_kien
        ),
    }))
);

function getFormTitle() {
    return formMode.value === 'create'
        ? props.createTitle
        : props.editTitle;
}

function normalizePhanTrams(phanTrams = []) {
    const result = phanTrams.map(item => ({
        ...item,
        min: item.loai === 'can_nang'
            ? (item.min ?? 0)
            : item.min,
    }));

    dieuKienDacBiet.forEach(dieuKien => {
        const exists = result.some(item =>
            item.loai === 'dac_biet'
            && item.ma_dieu_kien === dieuKien.ma_dieu_kien
        );

        if (!exists) {
            result.push({
                id: null,
                loai: 'dac_biet',
                ma_dieu_kien: dieuKien.ma_dieu_kien,
                phan_tram: 0,
            });
        }
    });

    return result;
}

function openCreateForm() {
    form.defaults(newItem());
    form.reset();
    form.clearErrors();

    formMode.value = 'create';
    formDialog.value.showModal();
}

function openEditForm(item) {
    form.processing = true;

    axios.get(route(props.routes.find, item.id))
        .then(response => {
            const cat = response.data;
            console.log(cat);
            form.defaults({
                id: cat.id,
                ten: cat.ten,
                chi_nhanh: cat.chi_nhanh,
                phuong_thuc_van_chuyen: cat.phuong_thuc_van_chuyen,
                gia_tri_tinh: cat.gia_tri_tinh,
                phanTrams: normalizePhanTrams(
                    cat.phanTrams ?? cat.phan_trams ?? []
                ),
            });

            form.reset();
            form.clearErrors();

            formMode.value = 'edit';
            formDialog.value.showModal();
        })
        .catch(error => {
            console.error(error);
        })
        .finally(() => {
            form.processing = false;
        });
}

function addPhanTramCanNang() {
    form.phanTrams.push({
        id: null,
        loai: 'can_nang',
        min: 0,
        max: null,
        phan_tram: 0,
    });
}

function removePhanTramCanNang(item) {
    const index = form.phanTrams.indexOf(item);

    if (index !== -1) {
        form.phanTrams.splice(index, 1);
    }
}

function submitForm() {
    const options = {
        onSuccess: () => {
            formDialog.value.close();
            form.defaults(newItem());
            form.reset();
        },
    };

    if (formMode.value === 'edit') {
        form.transform(data => ({
            ...data,
            _method: 'put',
        })).post(route(props.routes.update, form.id), options);
    } else {
        form.post(route(props.routes.store), options);
    }
}

// Đóng form
function closeForm() {
    formDialog.value.close();
}
</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="max-w-5xl mx-auto">
        <GCard>
            <template #title>
                {{ tableTitle }}
            </template>

            <GTable class="table-data" v-bind="{ ...tableOptions, ...tableData }">
                <template #toolbarRight>
                    <button class="button is-primary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>

                <template #cell-actions="{ row }">
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />

                    <GTableActionDelete :action-url="route(props.routes.delete, row.id)" :record="row"
                        :record-label="resourceName" title-attribute="ten" />
                </template>
            </GTable>
        </GCard>
    </AppLayout>

    <GDialog ref="formDialog">
        <template #title>
            {{ getFormTitle() }}
        </template>

        <template #content>
            <GForm id="formEdit" @submit="submitForm" class="overflow-y-auto" style="height: 60vh;">
                <GField :label="__('Tên')" for="ten" :error="form.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="form.ten" />
                </GField>

                <GField :label="__('Chi nhánh')" for="chi_nhanh" :error="form.errors.chi_nhanh" required>
                    <GTextInput id="chi_nhanh" v-model="form.chi_nhanh" />
                </GField>

                <GField :label="__('Phương thức vận chuyển')" for="phuong_thuc_van_chuyen"
                    :error="form.errors.phuong_thuc_van_chuyen" required>
                    <GSelect id="phuong_thuc_van_chuyen" v-model="form.phuong_thuc_van_chuyen" :options="phuongThucs" />
                </GField>

                <GField :label="__('Giá trị tính toán')" for="gia_tri_tinh" :error="form.errors.gia_tri_tinh" required>
                    <GTextInput id="gia_tri_tinh" v-model="form.gia_tri_tinh" />
                </GField>

                <!-- Cấu hình hoa hồng theo cân nặng -->
                <div class="mt-5">
                    <div class="is-flex is-justify-content-space-between is-align-items-center mb-3">
                        <div>
                            <strong class="is-size-6">
                                Hoa hồng theo cân nặng
                            </strong>
                            <p class="has-text-grey is-size-7">
                                Thiết lập tỷ lệ hoa hồng theo từng khoảng cân nặng.
                            </p>
                        </div>

                        <button type="button" class="button is-small is-info" @click="addPhanTramCanNang">
                            <i class="fa fa-plus mr-1"></i>
                            Thêm
                        </button>
                    </div>

                    <div class="table-container">
                        <table class="table is-fullwidth is-bordered is-hoverable is-vcentered">
                            <thead>
                                <tr class="has-background-light">
                                    <th class="has-text-centered" style="width: 30%">
                                        Từ (kg)
                                    </th>
                                    <th class="has-text-centered" style="width: 30%">
                                        Đến (kg)
                                    </th>
                                    <th class="has-text-centered" style="width: 30%">
                                        Hoa hồng (%)
                                    </th>
                                    <th class="has-text-centered" style="width: 10%">

                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="(item, index) in phanTramCanNang" :key="item.id ?? `weight-${index}`">
                                    <td>
                                        <GNumberInput v-model.number="item.min" :min="0" placeholder="0" />
                                    </td>

                                    <td>
                                        <GNumberInput v-model.number="item.max" :min="0" placeholder="Không giới hạn" />
                                    </td>

                                    <td>
                                        <GNumberInput v-model.number="item.phan_tram" :min="0" placeholder="0" />
                                    </td>

                                    <td class="has-text-centered" style="vertical-align: middle !important;">
                                        <button type="button" class="button is-small is-danger is-light" title="Xóa"
                                            @click="removePhanTramCanNang(item)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <tr v-if="phanTramCanNang.length === 0">
                                    <td colspan="4" class="has-text-centered has-text-grey py-4">
                                        Chưa có cấu hình cân nặng. Nhấn "Thêm" để bắt đầu.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="has-text-grey is-size-7">
                        <i class="fa fa-info-circle mr-1"></i>
                        Để trống cột "Đến (kg)" nếu khoảng cân nặng không có giới hạn trên.
                    </p>
                </div>

                <!-- Cấu hình hoa hồng đặc biệt -->
                <div class="mt-5">
                    <div class="mb-3">
                        <strong class="is-size-6">
                            Hoa hồng theo điều kiện đặc biệt
                        </strong>
                        <p class="has-text-grey is-size-7">
                            Thiết lập tỷ lệ riêng cho từng trường hợp giới thiệu.
                        </p>
                    </div>

                    <div class="table-container">
                        <table class="table is-fullwidth is-bordered is-hoverable is-vcentered">
                            <thead>
                                <tr class="has-background-light">
                                    <th>Điều kiện</th>
                                    <th class="has-text-centered" style="width: 35%">
                                        Hoa hồng (%)
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="dieuKien in phanTramDacBiet" :key="dieuKien.ma_dieu_kien">
                                    <td>
                                        {{ dieuKien.ten }}
                                    </td>

                                    <td>
                                        <GNumberInput v-if="dieuKien.config" v-model.number="dieuKien.config.phan_tram"
                                            :min="0" placeholder="0" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </GForm>
        </template>

        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">
                {{ __('Lưu lại') }}
            </button>

            <button type="button" class="button" :disabled="form.processing" @click.prevent="closeForm">
                {{ __('Huỷ') }}
            </button>
        </template>
    </GDialog>
</template>
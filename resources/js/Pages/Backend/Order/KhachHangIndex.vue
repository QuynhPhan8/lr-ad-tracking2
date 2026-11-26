<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput } from '@/Components/GForms/form';
import GRadioBox from '@/Components/GForms/GRadioBox.vue';
import GCheckbox from '@/Components/GForms/GCheckbox.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
    'khachHang',
    'loaiKH',
    'nguon',
    'diaDiemIds',
    'role'
]);

const title = props.pageTitle;
const breadcrumb = [
    { title: title },
];

const formDialog = ref(null);
const formMode = ref('create');

const form = useForm({
    ...props.khachHang
});

function getFormTitle() {
    return formMode.value === 'create' ? props.createTitle : props.editTitle
}

function openCreateForm() {
    form.reset();
    form.type = 'khachHang';
    formMode.value = 'create';
    formDialog.value.showModal();
}

function openEditForm(item) {
    form.processing = true;
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            let cat = response.data;
            form.id = cat.id;
            form.type = 'khachHang';
            form.ten = cat.ten;
            form.so_dien_thoai = cat.so_dien_thoai;
            form.dia_chi = cat.dia_chi;
            form.nguoi_gui = cat.nguoi_gui;
            form.nguoi_nhan = cat.nguoi_nhan;
            form.post_code = cat.post_code;
            form.state = cat.state;
            form.dia_diem_id = cat.dia_diem_id;
            form.loai_khach_hang = cat.loai_khach_hang;
            form.nguon_khach_hang = cat.nguon_khach_hang;

            formMode.value = 'edit';
            formDialog.value.showModal();
            form.processing = false;
        });
}

function submitForm() {
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    }
}
</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class=" mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data" v-bind="{ ...tableOptions, ...tableData }">

                <template #toolbarRight>
                    <a v-if="role === 'admin'" class="button is-secondary"
                        :href="route('backend.thongtinnguoi.export')">
                        {{ __('Xuất Excel') }}
                    </a>
                    <button class="button is-primary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>

                <template v-slot:cell-ten="{ row }">
                    <a @click="openEditForm(row)" class="pe-2">
                        {{ row.ten }}
                    </a>
                </template>

                <template v-slot:cell-so_dien_thoai="{ row }">
                    <span v-if="role === 'admin'">{{ row.so_dien_thoai }}</span>
                    <span v-else>{{ row.so_dien_thoai }}</span>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />
                    <GTableActionDelete :action-url="route(props.routes.delete, row.id)" :record="row"
                        :record-label="resourceName" title-attribute="ten" />
                    <!-- <i v-else class="bi bi-lock text-warning-500"></i> -->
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
                <input type="hidden" v-model="form.type">
                <GField :label="__('Tên')" for="ten" :error="form.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="form.ten" />
                </GField>
                <GField :label="__('Số điện thoại')" for="so_dien_thoai" :error="form.errors.so_dien_thoai">
                    <GTextInput id="so_dien_thoai" v-model="form.so_dien_thoai" />
                </GField>
                <GField :label="__('Loại khách hàng')" for="loai_khach_hang" :error="form.errors.loai_khach_hang"
                    required>
                    <GRadioBox id="loai_khach_hang" :options="loaiKH" option-list-class="grid lg:grid-cols-3 gap-2"
                        v-model="form.loai_khach_hang" />
                </GField>
                <div class="grid md:grid-cols-2 gap-3">
                    <GCheckbox v-model="form.nguoi_nhan" :label="__('Người nhận')" />
                    <GCheckbox v-model="form.nguoi_gui" :label="__('Người gửi')" />
                </div>
                <GField :label="__('Nguồn khách hàng')" for="nguon_khach_hang" :error="form.errors.nguon_khach_hang">
                    <GSelect2 id="nguon_khach_hang" v-model="form.nguon_khach_hang" :options="nguon"
                        :placeholder="'Chọn'" />
                </GField>
                <GField :label="__('Địa chỉ')" for="dia_chi" :error="form.errors.dia_chi" required>
                    <GTextInput id="dia_chi" v-model="form.dia_chi" />
                </GField>
                <div class="grid md:grid-cols-2 gap-3">
                    <GField :label="__('State')" for="state" :error="form.errors.state">
                        <GTextInput id="state" v-model="form.state" />
                    </GField>
                    <GField :label="__('Post code')" for="post_code" :error="form.errors.post_code">
                        <GTextInput id="post_code" v-model="form.post_code" />
                    </GField>
                </div>
                <GField :label="__('Quốc gia')" for="dia_diem_id" :error="form.errors.dia_diem_id" required>
                    <GSelect id="dia_diem_id" v-model="form.dia_diem_id" :options="diaDiemIds" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại')
            }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ')
            }}</button>
        </template>

    </GDialog>
</template>
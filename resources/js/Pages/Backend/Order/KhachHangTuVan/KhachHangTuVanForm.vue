<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    GForm,
    GField,
    GTextInput,
    GTextarea,
    GSelect,
} from '@/Components/GForms/form';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GRadioBox from '@/Components/GForms/GRadioBox.vue';

const props = defineProps([
    'khachHang',
    'phuongThuc',
    'diaChi',
    'tinhTrang',
    'quocGia',
    'nguon',
    'breadcrumb',
    'pageTitle',
    'formTitle',
    'routes',
    'resourceName',
]);

const formMode = computed(() => props.khachHang?.id > 0 ? 'edit' : 'create');

const form = useForm({
    ...props.khachHang
});

const submit = () => {
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.defaults(props.bangLuong)
                form.reset();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.defaults(props.bangLuong)
                form.reset();
            }
        });
    }
}
</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm>
            <div>
                <GCard>
                    <template #title>{{ formTitle }}</template>
                    <div class="space-y-2">

                    <div class="grid md:grid-cols-3 gap-3">
                        <div><span><strong>Người tạo liên hệ: </strong> {{ form.creator_name }}</span></div>
                        <GField :label="__('Ngày tiếp nhận')" for="ngay_tiep_nhan" :error="form.errors.ngay_tiep_nhan"
                            required>
                            <GDatepicker id="ngay_tiep_nhan" v-model="form.ngay_tiep_nhan" :enable-time="true" />
                        </GField>
                        <div><span><strong>Ngày cập nhật: </strong> {{ form.updated_at }}</span></div>
                    </div>
                    <div class="grid md:grid-cols-3 gap-3">

                        <GField :label="__('Tên liên hệ')" for="ten" :error="form.errors.ten" required>
                            <GTextInput id="ten" v-model="form.ten" />
                        </GField>

                        <GField :label="__('Link FB')" for="link_fb" :error="form.errors.link_fb" class="md:col-span-2">
                            <GTextarea id="link_fb" v-model="form.link_fb" />
                        </GField>
                    </div>
                    <div class="grid md:grid-cols-3 gap-3">
                        <GField :label="__('Số điện thoại')" for="so_dien_thoai" :error="form.errors.so_dien_thoai">
                            <GTextInput id="so_dien_thoai" v-model="form.so_dien_thoai" />
                        </GField>
                        <GField :label="__('Nguồn')" for="nguon_lien_lac" :error="form.errors.nguon_lien_lac">
                            <GSelect id="nguon_lien_lac" v-model="form.nguon_lien_lac" :options="nguon" :placeholder="'Chọn'"/>
                        </GField>
                        <GField :label="__('Khu vực')" for="dia_chi" :error="form.errors.dia_chi">
                            <GRadioBox id="dia_chi" :options="diaChi" option-list-class="grid lg:grid-cols-3 gap-2"
                        v-model="form.dia_chi" />
                        </GField>

                    </div>
                    <div class="grid md:grid-cols-3 gap-3">
                        <GField :label="__('Tình trạng')" for="tinh_trang" :error="form.errors.tinh_trang">
                        <GSelect id="tinh_trang" v-model="form.tinh_trang" :options="tinhTrang" :placeholder="'Chọn tình trạng'"/>
                    </GField>
                        <GField :label="__('Phương thức vận chuyển')" for="phuong_thuc_van_chuyen"
                            :error="form.errors.phuong_thuc_van_chuyen">
                            <GSelect id="phuong_thuc_van_chuyen" v-model="form.phuong_thuc_van_chuyen" :options="phuongThuc" :placeholder="'Chọn phương thức'"/>
                        </GField>
                        <GField :label="__('Quốc gia')" for="quoc_gia_id"
                            :error="form.errors.quoc_gia_id">
                            <GSelect id="quoc_gia_id" v-model="form.quoc_gia_id" :options="quocGia" :placeholder="'Chọn quốc gia'"/>
                        </GField>
                    </div>

                    <GField :label="__('Ghi chú')" for="ghi_chu" :error="form.errors.ghi_chu">
                        <GTextarea id="ghi_chu" v-model="form.ghi_chu" :row="10" style="height: 300px;"/>
                    </GField>
                    </div>
                </GCard>
                <div class="space-x-2 mt-4">
                    <button type="submit" :disabled="form.processing" class="button is-primary" @click="submit">{{
                        __('Lưu lại')
                        }}</button>
                    <DeleteAction v-if="formMode === 'edit'" class="ml-1 is-plain" :confirm-title="resourceName"
                        :action-url="route(routes.delete, khachHang.id)" :disabled="form.processing" />
                </div>
            </div>
        </GForm>
    </AppLayout>
</template>
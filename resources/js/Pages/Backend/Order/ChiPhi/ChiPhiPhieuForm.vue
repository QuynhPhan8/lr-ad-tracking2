<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    GForm,
    GField,
    GTextInput,
} from '@/Components/GForms/form';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import ChiTietPhieu from './Partials/ChiTietPhieu.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import axios from 'axios';

const props = defineProps([
    'phieu',
    'chiPhiIds',
    'danhMucIds',
    'breadcrumb',
    'pageTitle',
    'formTitle',
    'routes',
    'resourceName',
]);

const formMode = computed(() => props.phieu?.id > 0 ? 'edit' : 'create');

const form = useForm({
    ...props.phieu
});

const tableChiPhi = ref(null);
const submit = () => {
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.defaults(props.phieu)
                form.reset();
                tableChiPhi.value.reset();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.defaults(props.phieu)
                form.reset();
                tableChiPhi.value.reset();
            }
        });
    }
}

function handleData(data) {
    form.tong_tien = data; // Cập nhật giá trị của ref
}

const listChiPhis = ref(props.chiPhiIds);

function getListHangMuc(){
    axios.get(route('backend.phieuchiphi.get-hang-muc'), {
        params:{
            danh_muc_id: form.danh_muc_chi_phi_id,
        }
    })
    .then((response) =>{
        let cat = response.data;
        listChiPhis.value = cat;
    });
}

</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm>
            <div>
                <GCard>
                    <template #title>{{ formTitle }}</template>
                    <div class="grid md:grid-cols-3 gap-3">
                        <GField :label="__('Ngày tạo phiếu')" for="ngay_tao" :error="form.errors.ngay_tao" required>
                            <GDatepicker id="ngay_tao" v-model="form.ngay_tao" :enable-time="true" />
                        </GField>
                        <!-- <GField :label="__('Ngày bắt đầu')" for="ngay_bat_dau" :error="form.errors.ngay_bat_dau">
                            <GDatepicker id="ngay_bat_dau" v-model="form.ngay_bat_dau" :enable-time="true" />
                        </GField>
                        <GField :label="__('Ngày kết thúc')" for="ngay_ket_thuc" :error="form.errors.ngay_ket_thuc">
                            <GDatepicker id="ngay_ket_thuc" v-model="form.ngay_ket_thuc" :enable-time="true" />
                        </GField> -->
                    </div>
                    <GField :label="__('Tên phiếu')" for="ten" :error="form.errors.ten" required>
                        <GTextInput id="ten" v-model="form.ten" />
                    </GField>
                    <GField :label="__('Danh mục chi phí')" for="danh_muc_chi_phi_id" :error="form.errors.danh_muc_chi_phi_id" class="w-1/2">
                        <GSelect v-model="form.danh_muc_chi_phi_id" :options="danhMucIds" @change="getListHangMuc"/>
                    </GField>
                    <ChiTietPhieu
                        :chi-phis="form.chiPhis"
                        :chi-phi-ids="listChiPhis"
                        :phieu-chi-phi-id="form.id"
                        @dataFromChild="handleData" ref="tableChiPhi">
                    </ChiTietPhieu>
                </GCard>
                <div class="space-x-2 mt-4">
                    <button type="submit" :disabled="form.processing" class="button is-primary" @click="submit">{{
                        __('Lưu lại')
                        }}</button>
                    <DeleteAction v-if="formMode === 'edit'" class="ml-1 is-plain" :confirm-title="resourceName"
                        :action-url="route(routes.delete, phieu.id)" :disabled="form.processing" />
                </div>
            </div>
        </GForm>
    </AppLayout>
</template>
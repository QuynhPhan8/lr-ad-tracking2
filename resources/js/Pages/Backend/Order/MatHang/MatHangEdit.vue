<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import GField from '@/Components/GForms/GField.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GDialog from '@/Components/GDialog.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';

const props = defineProps(['donHang', 'matHang', 'matHangIds', 'donViMatHang', 'diaDiemIds','locked', 'role']);

const listMatHang = computed(() => {
  return props.matHang;
});

const editIndex = ref({});
const formMode = ref('');
const editItem = ref([]);

const startEdit = (item, idx) => {
    formMode.value = 'edit';
    editIndex.value[idx] = idx;
    editItem.value[item.id] = { ...item };
};

const cancelEdit = (item, idx) => {
    editIndex.value[idx] = -1;

    if (editItem.value[item.id]) {
        listMatHang.value[idx] = { ...editItem.value[item.id] };
        editItem.value[item.id] = null;
    }else if (!item.id) {
        listMatHang.value.splice(idx, 1);
    }
};

function addItem() {
    listMatHang.value.push({
        mat_hang_id: null,
        so_luong: null,
        dia_diem_id: null,
        don_gia: null,
        tong_cong: null,
        don_vi: null,
        ghi_chu: null,
    });

    const newIndex = listMatHang.value.length - 1;
    editIndex.value[newIndex] = newIndex;
}

async function deleteMatHang(item, idx) {
    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_delete', { name: item.ten_mat_hang }),
        questionTitle: __('admin.alert.confirm_delete_title', { name: __('mặt hàng') }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        router.delete(route('backend.donhang.remove-mat_hang', props.donHang.id), {
            data: {
                mat_hang_id: item.mat_hang_id
            }
        });
        listMatHang.value.splice(idx, 1);
    }
}

function reset() {
    editIndex.value = {};
}
defineExpose({
    reset
})

// modal
const formDialog = ref(null);
const formNew = useForm({
    ten: null,
})
function openCreateFormModal() {
    formNew.type = 'khachHang';
    formDialog.value.showModal();
}

function submitForm() {
    axios.post(route('backend.donhang.store-mat-hang'), {
        ten: formNew.ten,
    })
        .then((response) => {
            let cat = response.data;

            listMHIds.value.push({
                label: cat.ten,
                value: cat.id,
            });
            listMatHang.value[listMatHang.value.length - 1].mat_hang_id = cat.id;
        });
    formNew.reset();
    formDialog.value.close();
}

const calculatedTong = computed(()=>{
    return props.matHang.map(item => {
        let soLuong = parseFloat(item.so_luong) || 0;
        let donGia = parseFloat(item.don_gia) || 0;
        let tong = (soLuong * donGia).toFixed(3);
        tong = tong.replace(/\.?0+$/, '');
        item.tong_cong = tong;
        return tong;
    });
});
</script>

<template>
    <GCard class="mb-2">
        <template #title>
            {{ __('Thông tin mặt hàng') }}
        </template>
        <strong>*Đơn vị tính USD</strong>
        <div class="mt-2">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Mặt hàng
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Đơn vị
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Số lượng
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Nguồn gốc
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Đơn giá
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Tổng cộng
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-center">
                    <tr v-for="(item, idx) in matHang" :key="item.id">
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/4">
                            <span v-if="editIndex[idx] !== idx">{{ item.ten_mat_hang }}</span>
                            <GSelect2 v-else id="parent_id" v-model="item.mat_hang_id" :options="matHangIds"
                                :creatable="!role.includes('dai-ly')" @create="openCreateFormModal" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/6">
                            <span v-if="editIndex[idx] !== idx">{{ item.don_vi }}</span>
                            <GSelect v-else id="don_vi" v-model="item.don_vi" :options="donViMatHang" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 ">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.so_luong)  }}</span>
                            <GNumberInput v-else v-model="item.so_luong" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/6">
                            <span v-if="editIndex[idx] !== idx">{{ item.dia_diem }}</span>
                            <GSelect v-else v-model="item.dia_diem_id" :options="diaDiemIds" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.don_gia).toLocaleString('vi-VN')  }}</span>
                            <GNumberInput v-else v-model="item.don_gia" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.tong_cong).toLocaleString('vi-VN') }}</span>
                            <span v-else>{{ calculatedTong[idx] }}</span>
                        </td>
                        <td class="px-6 py-4 flex justify-start items-center space-x-2" v-if="!locked">
                            <button v-if="editIndex[idx] !== idx" @click="startEdit(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                v-tooltip="__('Sửa')">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button v-if="isAdding || editIndex[idx] === idx" @click="cancelEdit(item, idx)"
                                type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                v-tooltip="__('Huỷ')">
                                <i class="bi bi-x"></i>
                            </button>
                            <button v-if="editIndex[idx] !== idx" @click="deleteMatHang(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                v-tooltip="__('Xoá')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
            <button @click="addItem" type="button"
                class="mt-4 rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                v-tooltip="__('Thêm Mới')"
                v-if="!locked">
                <i class="bi bi-plus"></i>
            </button>
        </div>
    </GCard>
    <GDialog ref="formDialog">
        <template #title>Tạo mới mặt hàng</template>
        <template #content>
            <GForm id="formEdit">
                <GField :label="__('Tên mặt hàng')" for="ten" :error="formNew.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="formNew.ten" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" @click="submitForm">{{ __('Lưu lại') }}</button>
            <button class="button" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>

<style scoped>
/* Optional CSS for styling */
.table-actions button {
    margin-right: 5px;
}
</style>
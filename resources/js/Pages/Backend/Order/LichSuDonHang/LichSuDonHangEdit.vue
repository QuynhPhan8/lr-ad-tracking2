<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GTextarea from '@/Components/GForms/GTextarea.vue';

const props = defineProps(['donHang', 'tinhTrang', 'tinhTrangIds' ,'locked']);
const itemLichSu = computed(() => {
  return props.tinhTrang;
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
        itemLichSu.value[idx] = { ...editItem.value[item.id] };
        editItem.value[item.id] = [];
    }

    if (!item.id) {
        itemLichSu.value.splice(idx, 1);
    }
};

const addItem = () => {
    itemLichSu.value.push({
        id:null,
        thoi_gian_van_chuyen_form: null,
        tinh_trang_id: null,
        local: null,
        ghi_chu: null,
    });

    const newIndex = itemLichSu.value.length - 1;
    editIndex.value[newIndex] = newIndex;
}

async function deleteTinhTrang(item, idx) {
    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_delete', { name: item.ten }),
        questionTitle: __('admin.alert.confirm_delete_title', { name: __('tình trạng') }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        router.delete(route('backend.donhang.remove_tinh_trang', props.donHang.id), {
            data: {
                tinh_trang_id: item.tinh_trang_id
            }
        });
        itemLichSu.value.splice(idx, 1);
    }
}

function xemhanhtrinh(){
      let id = props.donHang.id;
      const url = route('backend.donhang.xem-hanh-trinh', { id: id });
      window.open(url, '_blank');
}
function reset() {
    editIndex.value = {};
}
defineExpose({
    reset
})

</script>

<template>
    <GCard>
        <template #title>{{ __('Lịch sử hành trình') }}</template>
        <div class="">
            <div>
                <button type="submit" class="button is-secondary float-end mb-2" @click.prevent="xemhanhtrinh">Xem hành trình</button>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Ngày
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Tình Trạng
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Local
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Ghi Chú
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(item, idx) in tinhTrang" :key="item.id">
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/5">
                            <span v-if="editIndex[idx] !== idx">{{ item.thoi_gian_van_chuyen }}</span>
                            <GDatepicker v-else v-model="item.thoi_gian_van_chuyen_form" :enable-time="true" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/3">
                            <span v-if="editIndex[idx] !== idx">{{ item.ten }}</span>
                            <GSelect id="parent_id" v-else v-model="item.tinh_trang_id" :options="tinhTrangIds" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ item.local }}</span>
                            <GTextInput v-else v-model="item.local" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ item.ghi_chu }}</span>
                            <GTextarea v-else v-model="item.ghi_chu" />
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
                            <button v-if="editIndex[idx] !== idx" @click="deleteTinhTrang(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                v-tooltip="__('Xoá')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
            <button @click = "addItem" type="button"
                class="mt-4 rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                v-tooltip="__('Thêm Mới')"
                v-if="!locked">
                <i class="bi bi-plus"></i>
            </button>
        </div>
    </GCard>

</template>

<style scoped>
/* Optional CSS for styling */
.table-actions button {
    margin-right: 5px;
}
</style>
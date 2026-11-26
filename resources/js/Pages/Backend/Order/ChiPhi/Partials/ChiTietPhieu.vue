<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import { watch } from 'vue';

const props = defineProps({
  phieuChiPhiId: [Number, String],
  chiPhis: {
    type: Array,
    default: () => []
  },
  chiPhiIds: {
    type: Array,
    default: () => []
  }
});

const listChiPhi = computed(() => {
  return props.chiPhis;
});
console.log(props.chiPhiIds);
const editIndex = ref({});
const formMode = ref('');
const editItem = ref([]);
const emit = defineEmits(['dataFromChild']);

const startEdit = (item, idx) => {
    formMode.value = 'edit';
    editIndex.value[idx] = idx;
    editItem.value[item.id] = { ...item };
};

const cancelEdit = (item, idx) => {
    editIndex.value[idx] = -1;
    console.log(item);
    if (editItem.value[item.id]) {
        listChiPhi.value[idx] = { ...editItem.value[item.id] };
        editItem.value[item.id] = null;
    }else if (!item.id) {
        listChiPhi.value.splice(idx, 1);
    }
};

function addItem() {
    listChiPhi.value.push({
        chi_phi_id: null,
        so_tien: null,
    });

    const newIndex = listChiPhi.value.length - 1;
    editIndex.value[newIndex] = newIndex;
}

async function deleteListThanhToan(item, idx) {
    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_delete', { name: item.ten_chi_phi }),
        questionTitle: __('admin.alert.confirm_delete_title', { name: __('chi phí') }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        router.delete(route('backend.phieuchiphi.remove-chi-phi', props.phieuChiPhiId), {
            data: {
                chi_phi_id: item.id,
            }
        });
        listChiPhi.value.splice(idx, 1);
    }
}

const tongTien = computed(() => {
    let tien =  props.chiPhis.reduce(
        (accumulator, currentValue) => {
            if (currentValue.so_tien) {
                return accumulator + parseFloat(currentValue.so_tien)
            }
            return accumulator;
        },
        0,
    );
    emit('dataFromChild', tien);
    return tien;
})

function reset() {
    editIndex.value = {};
}
defineExpose({
    reset
})

// const localChiPhiIds = ref([]);

// watch(() => props.chiPhiIds, (newVal) => {
//   console.log('🟡 chiPhiIds mới:', newVal);
//   localChiPhiIds.value = [...newVal];
// }, { immediate: true });

</script>

<template>
    <GCard class="mt-2">
        <template #title>{{ __('Chi tiết chi phí') }}</template>
        <div class="">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Loại chi phí
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Số tiền
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(item, idx) in listChiPhi" :key="item.id">
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/3">
                            <span v-if="editIndex[idx] !== idx">{{ item.ten_chi_phi }}</span>
                            <GSelect v-else v-model="item.chi_phi_id" :options="chiPhiIds" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/3">
                            <span v-if="editIndex[idx] !== idx">{{ item.so_tien.toLocaleString('vi-VN') }}</span>
                            <GNumberInput v-else id="so_tien" v-model="item.so_tien" />
                        </td>
                        <td class="px-6 py-4 flex justify-start items-center space-x-2">
                            <button v-if="editIndex[idx] !== idx" @click="startEdit(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                :data-tooltip="__('Sửa')">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button v-if="editIndex[idx] === idx" @click="cancelEdit(item, idx)"
                                type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                :data-tooltip="__('Huỷ')">
                                <i class="bi bi-x"></i>
                            </button>
                            <button v-if="editIndex[idx] !== idx" @click="deleteListThanhToan(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                :data-tooltip="__('Xoá')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button @click="addItem" type="button"
                class="mt-4 rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                :data-tooltip="__('Thêm Mới')">
                <i class="bi bi-plus"></i>
            </button>
            <div class="float-end mb-2">
                <strong>Tổng tiền: </strong>
                <span>{{ tongTien.toLocaleString('vi-VN') }}</span>
            </div>
        </div>
    </GCard>

</template>

<style scoped>
/* Optional CSS for styling */
.table-actions button {
    margin-right: 5px;
}
</style>
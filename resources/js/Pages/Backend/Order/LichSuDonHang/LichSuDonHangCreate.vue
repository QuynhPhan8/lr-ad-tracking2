<script setup>
import { ref } from 'vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GSelect from '@/Components/GForms/GSelect.vue';

const props = defineProps(['donHang', 'tinhTrang', 'tinhTrangIds']);
const itemLichSu = ref(props.tinhTrang);

function addItem() {
    itemLichSu.value.push({
        thoi_gian_van_chuyen: null,
        tinh_trang_id: null,
        local: null,
        ghi_chu: null,
    });
}
function removeItem(idx) {
    itemLichSu.value.splice(idx, 1);
}

</script>

<template>
    <GCard>
        <template #title>{{ __('Lịch sử hành trình') }}</template>
        <div class="">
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
                    <tr v-for="(item, idx) in itemLichSu" :key="idx">
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/4">
                            <GDatepicker v-model="item.thoi_gian_van_chuyen" :enable-time="true" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/3">
                            <GSelect id="parent_id" v-model="item.tinh_trang_id" :options="tinhTrangIds" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <GTextInput v-model="item.local" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <GTextInput v-model="item.ghi_chu" />
                        </td>
                        <td class="px-6 py-4 flex justify-start items-center space-x-2">

                            <button @click="removeItem(idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                :data-tooltip="__('Huỷ')">
                                <i class="bi bi-x"></i>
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
        </div>
    </GCard>

</template>

<style scoped>
/* Optional CSS for styling */
.table-actions button {
    margin-right: 5px;
}
</style>
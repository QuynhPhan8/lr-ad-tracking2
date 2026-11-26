<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import PackagePhotoGallery from './Partials/PackagePhotoGallery.vue';

const props = defineProps(['donHang', 'goiHang', 'type', 'grossWeight', 'giaTriTinh', 'locked', 'role']);;

const listGoiHang = computed(() => {
    return props.goiHang;
});
const editIndex = ref({});
const formMode = ref('');
const editItem = ref([]);

const startEdit = (item, idx) => {
    formMode.value = 'edit';
    editIndex.value[idx] = idx;
    editItem.value[idx] = {
        ...item,
        photos: [...(item.photos || [])],
        photo_urls: [...(item.photo_urls || [])],
    };

};

const cancelEdit = (item, idx) => {
    editIndex.value[idx] = -1;
    if (editItem.value[idx]) {
        listGoiHang.value[idx] = {
            ...editItem.value[idx],
            
            photos: [...(editItem.value[idx].photos || [])],
            photo_urls: [...(editItem.value[idx].photo_urls || [])],

            pending_photos: [],
            removed_photos: [],
        };

        editItem.value[idx] = [];
    }
    if (!item.id) {
        listGoiHang.value.splice(idx, 1);
    }
};

function addItem() {
    listGoiHang.value.push({
        so_kien: null,
        type: null,
        length: null,
        width: null,
        height: null,
        weight: null,
        convert_weight: null,
        ma_giao_noi_dia: null,
        photos: [],
        photo_urls: [],
        pending_photos: [],
        removed_photos: [],
    });

    const newIndex = listGoiHang.value.length - 1;
    editIndex.value[newIndex] = newIndex;
}

async function deleteGoiHang(item, idx) {
    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_delete', { name: item.so_kien }),
        questionTitle: __('admin.alert.confirm_delete_title', { name: __('gói hàng') }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        router.delete(route('backend.donhang.remove-goi_hang', item.id), {
            data: {
                don_hang_id: props.donHang.id,
            }
        });
        listGoiHang.value.splice(idx, 1);
    }
}

function reset() {
    editIndex.value = {};
}
defineExpose({
    reset
})

const tong = computed(() => {
    return props.goiHang.reduce(
        (accumulator, currentValue) => {
            if (currentValue.weight) {
                return accumulator + parseFloat(currentValue.weight)
            }
            return accumulator;
        },
        0,
    );
})

const convertW = computed(() => {
    return props.goiHang.map(item => {
        if (item.height || item.length || item.width) {
            let H = parseFloat(item.height || 0);
            let L = parseFloat(item.length || 0);
            let W = parseFloat(item.width || 0);
            let donVi = props.giaTriTinh;
            let convert = (H * L * W) / donVi;
            item.convert_weight = convert;

            if (convert < 20) {
                convert = Math.ceil(convert * 2) / 2; // Làm tròn lên đến 0.5 gần nhất
            } else {
                convert = Math.ceil(convert); // Làm tròn lên đến 1 gần nhất
            }
            return convert;
        };
        return 0;
    });
})

const totalCharW = computed(() => {
    let total = convertW.value.reduce((total, char) => total + char, 0);

    if (total < 20) {
        total = Math.ceil(total * 2) / 2; // Làm tròn lên đến 0.5 gần nhất
    } else {
        total = Math.ceil(total); // Làm tròn lên đến 1 gần nhất
    }

    return total;

});

const chargeableWeight = computed(() => {
    return props.goiHang.map((item, idx) => {
        const convertWeight = Number(convertW.value[idx] || 0);
        const actualWeight = Number(item.weight || 0);

        return Math.max(convertWeight, actualWeight);
    });
});
const totalChargeableWeight = computed(() => {
    const total = chargeableWeight.value.reduce(
        (sum, cw) => sum + Number(cw || 0),
        0
    );

    if (total < 20) {
        return Math.ceil(total * 2) / 2;
    }

    return Math.ceil(total);
});

const emit = defineEmits(['update:cw']);

watch(
    totalChargeableWeight,
    (value) => {
        emit('update:cw', value);
    },
    { deep: true, }
);
</script>

<template>
    <GCard class="mb-2">
        <template #title>
            {{ __('Thông tin gói hàng') }}
        </template>
        <strong>Số kiện: tổng số lượng kiện hàng</strong>
        <div class="mt-2">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Số kiện
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Type
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Length (cm)
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Width (cm)
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Height (cm)
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Volume Weight
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Weight (Kg)
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Chargeable Weight
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Mã giao hàng nội địa
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-medium text-gray-900 uppercase tracking-wider">
                            Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-center">
                    <tr v-for="(item, idx) in goiHang" :key="item.id ?? idx">
                        <td class="px-2 py-4 whitespace-normal break-words text-sm">
                            <span v-if="editIndex[idx] !== idx">{{ item.so_kien }}</span>
                            <GTextInput v-else id="so_kien" v-model="item.so_kien" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/5">
                            <span v-if="editIndex[idx] !== idx">{{ item.type_label }}</span>
                            <GSelect v-else id="type" v-model="item.type" :options="type" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.length) }}</span>
                            <GNumberInput v-else id="length" v-model="item.length" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 ">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.width) }}</span>
                            <GNumberInput v-else id="width" v-model="item.width" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.height) }}</span>
                            <GNumberInput v-else id="heigth" v-model="item.height" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span>{{ convertW[idx] }}</span>
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span v-if="editIndex[idx] !== idx">{{ parseFloat(item.weight) }}</span>
                            <GNumberInput v-else id="weight" v-model="item.weight" />
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900">
                            <span>{{ chargeableWeight[idx] }}</span>
                        </td>
                        <td class="px-2 py-4 whitespace-normal break-words text-sm text-gray-900 w-1/4">
                            <span v-if="editIndex[idx] !== idx || role == 'dai-ly'">{{ item.ma_giao_noi_dia }}</span>
                            <GTextInput v-else id="ma_giao_noi_dia" v-model="item.ma_giao_noi_dia" />
                        </td>
                        <td class="px-2 py-4 flex justify-start items-center space-x-2" v-if="!locked">
                            <PackagePhotoGallery :package-id="item.id ?? null"
                                v-model:photos="item.photos"
                                v-model:pending-photos="item.pending_photos"
                                v-model:removed-photos="item.removed_photos"
                                :photo-urls="item.photo_urls || []"
                                :editable="!locked && editIndex[idx] === idx" />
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
                            <button v-if="editIndex[idx] !== idx" @click="deleteGoiHang(item, idx)" type="button"
                                class="rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                                v-tooltip="__('Xoá')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="flex justify-between">
                <button @click="addItem" type="button"
                    class="mt-4 rounded-full h-8 w-8 flex items-center justify-center bg-gray-100 text-gray-900"
                    v-tooltip="__('Thêm Mới')" v-if="!locked">
                    <i class="bi bi-plus"></i>
                </button>

                <div class="grid grid-col-2">
                    <div>
                        <strong>Gross Weight: </strong>
                        <span>{{ tong }}</span>
                    </div>
                    <div>
                        <strong>Total Volume Weight: </strong>
                        <span>{{ totalCharW }}</span>
                    </div>
                    <div>
                        <strong>Chargeable Weight: </strong>
                        <span>{{ totalChargeableWeight }}</span>
                    </div>
                </div>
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
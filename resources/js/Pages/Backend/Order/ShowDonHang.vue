<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { GTable } from '@/Components/Table/table';
import GCard from '@/Components/GCard.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import { useForm } from '@inertiajs/vue3';
import LineChart from '@/Components/Chartjs/LineChart.vue';
import BarChart from '@/Components/Chartjs/BarChart.vue';

const props = defineProps([
    'listThongTin',
    'topDiaDiem',
    'topDiaDiemDenKG',
    'listTotal',
    'count_NewKH',
    'totalDonHangHomNay',
    'nhanVienTableData',
    'khachHangTableData',
    'publishedMonths',
    'NVtableOptions',
    'KHtableOptions',
    'filters',
    'year',
    'role',
]);

let donHang = props.listThongTin;

const form = useForm({
    date: props.filters.date ?? 'current',
});
function getMonth() {
    form.get(route('backend.index'), {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults();
        },
    });
}

</script>

<template>
    <AppLayout :title="'Thống kê trong tháng'" :breadcrumb="breadcrumb" content-class="mx-auto">
        <div v-if="role != 'dai-ly'">
            <div class="flex flex-row items-end gap-4 mb-4">
                <div class="w-1/4">
                    <label class="block text-sm font-medium mb-1">LỰA CHỌN THÁNG CẦN XEM</label>
                    <GSelect v-model="form.date" :options="publishedMonths" />
                </div>
                <button class="button is-primary" @click="getMonth">XEM</button>
            </div>

            <!-- đơn hàng -->
            <div class="grid grid-cols-7 gap-4">
                <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng số bill</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.tong_don_hang }}
                    </h6>
                </div>
                <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng cân nặng</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.tong_can_nang }}
                        KG
                    </h6>
                </div>
                <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng Doanh Thu</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.doanh_thu }}
                    </h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng cước đại lý</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.tong_cuoc_dai_ly
                        }}</h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng chi phí</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.tong_chi_phi }}
                    </h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">LN đã trừ CP</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.loi_nhuan }}
                    </h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">LN gộp tổng</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ donHang.loi_nhuan_gop }}
                    </h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Công nợ chưa thanh
                        toán
                        đại lý</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{
                        donHang.tong_chua_thanh_dai_ly }}</h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Công nợ khách hàng
                        chưa
                        thanh toán</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{
                        donHang.tong_khach_chua_thanh_toan }}</h6>
                </div>
                <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng đơn chưa giao
                    </h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{
                        donHang.tong_don_chua_giao }}</h6>
                </div>
                <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Số khách hàng mới</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{
                        count_NewKH }}</h6>
                </div>

                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tỉ suất lợi nhuận</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{
                        donHang.ti_suat_loi_nhuan }}
                        %</h6>
                </div>
                <div v-if="role === 'admin'" class="p-6 bg-white border-b border-gray-200 rounded-lg">
                    <h2 class="text-heading text-lg text-center leading-tight font-semibold mb-2">Tổng đơn hôm nay</h2>
                    <h6 class="text-heading text-xl text-center leading-tight font-semibold">{{ totalDonHangHomNay }}
                    </h6>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-4 mt-4 mb-4">
                <GCard>
                    <template #title>{{ 'Top 10 khách hàng (người gửi)' }}</template>
                    <GTable class="table-data" v-bind="{ ...KHtableOptions, ...khachHangTableData }" />
                </GCard>

                <GCard v-if="role === 'admin'">
                    <template #title>{{ 'Top 10 nhân viên' }}</template>
                    <GTable class="table-data" v-bind="{ ...NVtableOptions, ...nhanVienTableData }" />
                </GCard>
            </div>
            <!-- chart -->
            <div class="grid grid-cols-2 gap-4 mt-4 mb-4">
                <BarChart :data="topDiaDiem" :title="'Top 10 địa điểm'" :dataset-label="'Tổng doanh thu'"
                    :y-axis-title="'Doanh thu VND'" :chart-title="'Tổng doanh thu theo tháng'" />
                <BarChart :data="topDiaDiemDenKG" :title="'Top 10 địa điểm (theo KG)'" :dataset-label="'Tổng KG'"
                    :y-axis-title="'KG'" :chart-title="'Tổng KG theo tháng'" />
            </div>
            <LineChart :data="listTotal" :title="'Thống kê doanh thu năm ' + year" />
        </div>
    </AppLayout>
</template>

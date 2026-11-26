<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GCard from '@/Components/GCard.vue';
import GSwitch from '@/Components/GForms/GSwitch.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GoiHangEdit from '../GoiHang/GoiHangEdit.vue';
import MatHangEdit from '../MatHang/MatHangEdit.vue';
import LichSuDonHangEdit from '../LichSuDonHang/LichSuDonHangEdit.vue';
import { watch } from 'vue';
import axios from 'axios';
import GTextarea from '@/Components/GForms/GTextarea.vue';
import LichSuDonHangCreate from '../LichSuDonHang/LichSuDonHangCreate.vue';

const props = defineProps([
    'donHang',
    'tinhTrangIds',
    'matHangIds',
    'diaDiemIds',
    'doiTacIds',
    'dichVuIds',
    'daiLy',
    'nguoiBan',
    'nguoiNhanIds',
    'pageTitle',
    'formTitle',
    'breadcrumb',
    'routes',
    'resourceName',
    'donViMatHang',
    'typeGoiHang',
    'role',
]);
const tableList = ref(null);
const tableListMH = ref(null);
const tableListGH = ref(null);

const form = useForm({
    ...props.donHang,
    nguoi_ban_hang_id: props.nguoiBan.id ?? null,
    dai_ly_id: props.daiLy.id ?? null,
});

function selectItemNgN(item) {
    form.nguoi_nhan_id = item.id;
    form.nguoiNhan.ten = item.ten;
    form.nguoiNhan.quoc_gia = item.quoc_gia;
    form.nguoiNhan.dia_chi = item.dia_chi;
    form.nguoiNhan.phone = item.phone;
    form.nguoiNhan.so_dien_thoai = item.so_dien_thoai;
    form.nguoiNhan.post_code = item.post_code;
    form.nguoiNhan.state = item.state;
    form.nguoiNhan.quoc_gia = item.quoc_gia;
}

function selectItemDV() {
    let id = form.dich_vu_id;

    axios.get(route('backend.dichvu.find', id))
        .then((response) => {
            let cat = response.data;
            form.dich_vu_id = cat.id;
            form.dichVu.chi_nhanh = cat.chi_nhanh;
            form.dichVu.gia_tri_tinh = cat.gia_tri_tinh;
        });
}

const cuocBan = computed(() => {
    if (form.don_gia && form.chargeable_weight) {
        let DIM = parseFloat(form.chargeable_weight) || 0;
        let gia = parseFloat(form.don_gia) || 0;
        let cuocBan = parseFloat(DIM * gia);
        form.cuoc_ban = cuocBan;
        return cuocBan;
    }
    return form.cuoc_ban;
})
const loinhuan = computed(() => {
    const cuocBanLe = parseFloat(form.cuoc_ban_le || 0);
    const cuocDL = parseFloat(form.cuoc_dai_ly || 0);
    const phuThu = parseFloat(form.phu_thu || 0);
    const cuocGrab = parseFloat(form.cuoc_lalamove || 0);
    const cuocDenBu = parseFloat(form.cuoc_den_bu || 0);
    const tienHoaHong = parseFloat(form.thuong_hoa_hong || 0);
    const giamGia = parseFloat(form.giam_gia || 0);
    const cuocBanValue = parseFloat(cuocBan.value || 0);

    // Điều kiện để tính toán: có ít nhất một giá trị và cuoc_dai_ly > 0
    const shouldCalculate =
        (cuocBanValue || cuocDL || phuThu || cuocGrab || cuocBanLe || cuocDenBu || giamGia || tienHoaHong) &&
        cuocDL > 0;

    if (shouldCalculate) {
        const loiNhuan = parseFloat(
            cuocBanValue + cuocBanLe - cuocDL + phuThu - cuocGrab - tienHoaHong - giamGia - cuocDenBu
        );
        form.loi_nhuan = loiNhuan;
        return loiNhuan;
    } else {
        form.loi_nhuan = 0;
        return 0;
    }
});

const tongcuocbanVAT = computed(() => {
    if (cuocBan.value || form.cuoc_dai_ly || form.phu_thu) {
        let phuThu = parseFloat(form.phu_thu || 0);
        let cuocBanLe = parseFloat(form.cuoc_ban_le);
        let giamGia = parseFloat(form.giam_gia) || 0;
        let tongCuocBan = parseFloat(cuocBan.value + cuocBanLe + phuThu - giamGia);
        let vat = parseFloat(form.vat || 0);
        let tongCuocBanVAT = parseFloat(tongCuocBan * ((100 + vat) / 100));
        return tongCuocBanVAT;
    }
    return 0;
});

function printLabel() {
    form.post(route('backend.donhang.print_label'), {
        donHang: props.donHang,
    })
}
function printBill() {
    form.post(route('backend.donhang.print_bill'), {
        donHang: props.donHang,
    })
}
function printDebit() {
    preparePrint('debit');

    form.post(route('backend.donhang.print_debit'), {
        donHang: props.donHang,
        onFinish: () => {
            setTimeout(resetTitle, 800);
        }
    });
}

function printInvoice() {
    preparePrint('invoice');

    form.post(route('backend.donhang.print_invoice'), {
        ...props.donHang,
        onFinish: () => {
            setTimeout(resetTitle, 800);
        }
    });
}

function resetTitle() {
    document.title = props.pageTitle;
}

function preparePrint(type) {
    const donHang = props?.donHang;
    if (!donHang) return;

    const maNoiBo = donHang.so_van_don_noi_bo || '';
    const tenNguoiNhan = donHang.nguoiNhan?.ten || '';

    const safeTenNguoiNhan = tenNguoiNhan
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-zA-Z0-9 ]/g, '')
        .trim()
        .replace(/\s+/g, '_');

    document.title =
        type === 'debit'
            ? `Debit_${maNoiBo}_${safeTenNguoiNhan}`
            : `Invoice_${maNoiBo}`;
}

function submit() {
    if (form.id) {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.defaults(props.donHang)
                form.reset();
                tableList.value.reset();
                tableListMH.value.reset();
                tableListGH.value.reset();
            }
        })
    } else {
        form.post(route(props.routes.store,'default'), {
            onSuccess: () => {
                form.defaults(props.donHang);
                form.reset();
            },
        });
    }
}

const buildPackageCodes = () => {
    if (!Array.isArray(form.goiHangs)) return []

    return [...new Set(
        form.goiHangs
            .map(item => item?.ma_giao_noi_dia?.trim())
            .filter(Boolean)
    )]
}

let oldPackageCodes = []

watch(
    () => form.goiHangs.map(i => i.ma_giao_noi_dia),
    () => {
        const newPackageCodes = buildPackageCodes()

        const currentCodes = (form.ma_noi_dia || '')
            .split(',')
            .map(i => i.trim())
            .filter(Boolean)

        // loại:
        // - mã gói hàng cũ
        // - mã gói hàng mới
        // để tránh duplicate khi load lần đầu
        const manualCodes = currentCodes.filter(code =>
            !oldPackageCodes.includes(code) &&
            !newPackageCodes.includes(code)
        )

        form.ma_noi_dia = [
            ...manualCodes,
            ...newPackageCodes
        ].join(', ')

        oldPackageCodes = [...newPackageCodes]
    },
    { immediate: true }
)

</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm>
            <div class="grid md:grid-cols-4 gap-4">
                <div class="space-y-4">
                    <GCard>
                        <template #title>Thông tin người bán hàng</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người bán hàng')" for="nguoi_ban_hang_id"
                                :error="form.errors.nguoi_ban_hang_id">
                                <span>{{ nguoiBan.ten }}</span>
                            </GField>
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span>{{ nguoiBan.so_dien_thoai }}</span>
                            </GField>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người gửi</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên đại lý')">
                                <span>{{ daiLy.ten_dai_ly }}</span>
                            </GField>
                            <GField :label="__('Tên người đại diện')">
                                <span>{{ daiLy.ten_nguoi_dai_dien }}</span>
                            </GField>
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span>{{ daiLy.phone }}</span>
                            </GField>
                            <GField :label="__('Địa chỉ')" for="dia_chi">
                                <span>{{ daiLy.dia_chi }}</span>
                            </GField>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người nhận</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người nhận')" for="nguoi_nhan_id"
                                :error="form.errors.nguoi_nhan_id" required>
                                <GSelect2 id="nguoi_nhan_id" v-model="form.nguoi_nhan_id" autocomplete
                                    :search-url="route('backend.thongtinnguoi.searchKH')" @select='selectItemNgN'/>
                            </GField>

                            <GField :label="__('Số điện thoại')" for="phone">
                                <span v-if="role === 'admin'">{{ form.nguoiNhan.so_dien_thoai }}</span>
                                <span v-else>{{ form.nguoiNhan.phone }}</span>
                            </GField>
                            <GField :label="__('Địa chỉ')" for="dia_chi">
                                <span>{{ form.nguoiNhan.dia_chi }}</span>
                            </GField>
                            <GField :label="__('State')" for="state">
                                <span>{{ form.nguoiNhan.state }}</span>
                            </GField>
                            <GField :label="__('Post Code')" for="post_code">
                                <span>{{ form.nguoiNhan.post_code }}</span>
                            </GField>
                            <GField :label="__('Quốc gia')" for="quoc_gia">
                                <span>{{ form.nguoiNhan.quoc_gia }}</span>
                            </GField>
                        </div>
                    </GCard>
                </div>
                <div class="md:col-span-3">
                    <GCard>
                        <!-- <div class="grid-col-3">
                            <button class="button is-primary btn-print float-end " @click.prevent="printLabel">
                                {{ __('In Label') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printBill">
                                {{ __('In Bill') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printDebit">
                                {{ __('In Debit') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printInvoice">
                                {{ __('In Invoice') }}</button>
                        </div><br> -->
                        <template #title>{{ formTitle }}</template>
                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Ngày tạo đơn')" for="ngay_tao" :error="form.errors.ngay_tao">
                                <GDatepicker v-model="form.ngay_tao" :enable-time="true" disabled></GDatepicker>
                            </GField>
                        </div>

                        <GField :label="__('Tên mặt hàng')" for="ten_mat_hang" :error="form.errors.ten_mat_hang"
                            required>
                            <GTextInput id="ten_mat_hang" v-model="form.ten_mat_hang" />
                        </GField>
                        <GField :label="__('Ghi chú')" for="ghi_chu" :error="form.errors.ghi_chu">
                            <GTextInput id="ghi_chu" v-model="form.ghi_chu" />
                        </GField>
                        <GField :label="__('Tình trạng hiện tại')" for="tinh_trang_hien_tai"
                            :error="form.errors.tinh_trang_hien_tai">
                            <GTextInput id="tinh_trang_hien_tai" v-model="form.tinh_trang_hien_tai" readonly />
                        </GField>

                        <GoiHangEdit :don-hang="donHang" :goi-hang="form.goiHangs" :type="typeGoiHang"
                            :gross-weight="form.gross_weight" :gia-tri-tinh="form.dichVu.gia_tri_tinh" :role="role"
                            ref="tableListGH">
                        </GoiHangEdit>

                        <MatHangEdit :don-hang="donHang" :mat-hang="form.matHangs" :mat-hang-ids="matHangIds"
                            :don-vi-mat-hang="donViMatHang" :dia-diem-ids="diaDiemIds" :role="role" ref="tableListMH">
                        </MatHangEdit>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Số vận đơn nội bộ')" for="so_van_don_noi_bo"
                                :error="form.errors.so_van_don_noi_bo">
                                <GTextInput id="so_van_don_noi_bo" v-model="form.so_van_don_noi_bo" readonly />
                            </GField>
                        </div>

                        <GField :label="__('Mã giao hàng nội địa')" for="ma_noi_dia" :error="form.errors.ma_noi_dia">
                            <GTextarea id="ma_noi_dia" v-model="form.ma_noi_dia" readonly />
                        </GField>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Thời gian giao hàng dự kiến')" for="thoi_gian_giao_du_kien"
                                :error="form.errors.thoi_gian_giao_du_kien">
                                <GTextInput v-model="form.thoi_gian_giao_du_kien"></GTextInput>
                            </GField>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3">
                            <GField :label="__('Địa điểm đến')" for="dia_diem_den_id"
                                :error="form.errors.dia_diem_den_id" required>
                                <GSelect id="dia_diem_den_id" v-model="form.dia_diem_den_id" :options="diaDiemIds" />
                            </GField>
                            <GField :label="__('Dịch vụ')" for="dich_vu_id" :error="form.errors.dich_vu_id" required>
                                <GSelect id="dich_vu_id" :placeholder="__('Chọn dịch vụ')" :options="dichVuIds"
                                    v-model="form.dich_vu_id" @change='selectItemDV' />
                            </GField>

                            <GField :label="__('Chi nhánh')" for="chi_nhanh">
                                <GTextInput id="chi_nhanh" v-model="form.dichVu.chi_nhanh" readonly />
                            </GField>
                        </div>
                        <div class="grid md:grid-cols-2 gap-3">
                            <div>
                                <GField :label="__('Chargeable Weight (KG)')" for="chargeable_weight"
                                    :error="form.errors.chargeable_weight">
                                    <GNumberInput id="chargeable_weight" v-model="form.chargeable_weight" />
                                </GField>
                            </div>
                            <GField :label="__('Đơn giá')" for="don_gia" :error="form.errors.don_gia">
                                <GNumberInput v-model="form.don_gia" />
                            </GField>
                        </div>

                        <div class="mt-4 grid grid-cols-4">
                            <strong>*Đơn vị tính VNĐ</strong>
                        </div>

                        <div class="grid md:grid-cols-5 gap-3">
                            <GField :label="__('Cước bán lẻ')" for="cuoc_ban_le" :error="form.errors.cuoc_ban_le">
                                <GNumberInput id="cuoc_ban_le" v-model="form.cuoc_ban_le" readonly />
                            </GField>
                            <GField :label="__('Phụ thu')" for="phu_thu" :error="form.errors.phu_thu">
                                <GNumberInput id="phu_thu" v-model="form.phu_thu" />
                            </GField>
                            <GField :label="__('VAT (%)')" for="vat" :error="form.errors.vat">
                                <GNumberInput id="vat" v-model="form.vat" readonly/>
                            </GField>
                            <GField :label="__('Tổng cước bán')">
                                <span>{{ tongcuocbanVAT.toLocaleString('vi-VN') }}</span>
                            </GField>
                        </div>

                        <button type="submit" class="button btn-donhang is-primary " @click.prevent="submit">
                            {{ __('Lưu lại') }}</button>
                    </GCard>
                </div>
            </div>
        </GForm>

    </AppLayout>
</template>

<style scoped>
.btn-donhang {
    margin-top: 10px;
}
</style>
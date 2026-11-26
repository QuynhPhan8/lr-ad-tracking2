<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GCard from '@/Components/GCard.vue';
import GSwitch from '@/Components/GForms/GSwitch.vue';
import GoiHangEdit from '../GoiHang/GoiHangEdit.vue';
import MatHangEdit from '../MatHang/MatHangEdit.vue';
import LichSuDonHangEdit from '../LichSuDonHang/LichSuDonHangEdit.vue';
import { watch } from 'vue';

const props = defineProps([
    'pageTitle',
    'formTitle',
    'breadcrumb',
    'donHang',
    'role',
]);

// onMounted(() => {
//     if (props.message) {
//         ToastSuccess(props.message);
//     }
// });

const isPrint = ref(false);
const form = useForm({
    ...props.donHang
});

const tongcuocbanVAT = computed(() => {
    if (form.cuoc_ban || form.cuoc_dai_ly || form.phu_thu) {
        let phuThu = parseFloat(form.phu_thu || 0);
        let cuocBan = parseFloat(form.cuoc_ban || 0);
        let tongCuocBan = parseFloat(cuocBan + phuThu);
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
    form.post(route('backend.donhang.print_debit'), {
        donHang: props.donHang,
    })
}
function printInvoice() {
    isPrint.value = true;
    form.post(route('backend.donhang.print_invoice'), {
        ...props.donHang,
        onSuccess: () => {
            isPrint.value = false;
        }
    });
}

watch(isPrint, (newValue) => {
    if (newValue) {
        let ma_noi_bo = props.donHang.so_van_don_noi_bo;
        document.title = `Invoice_${ma_noi_bo}`;
    } else {
        document.title = props.pageTitle;
    }
});

function openLock(){
    form.get(route('backend.donhang.open_lock', form.id));
}
</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm>
            <div class="grid md:grid-cols-4 gap-4">
                <div class="space-y-4">
                    <GCard>
                        <template #title>Thông tin người bán hàng</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người bán hàng')">
                                <span>{{ form.nguoiBan.ten }}</span>
                            </GField>
                            <GSwitch :label="__('Đã thanh toán cho đại lý')" id="da_thanh_toan_dai_ly"
                                v-model="form.da_thanh_toan_dai_ly" readonly/>
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span v-if="role === 'admin'">{{ form.nguoiBan.so_dien_thoai }}</span>
                                <span v-else>{{ form.nguoiBan.phone }}</span>
                            </GField>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người gửi</template>
                        <div class="space-y-4">
                            <GField :label="__('Tên người gửi')">
                                <span>{{ form.nguoiGui.ten }}</span>
                            </GField>
                            <GSwitch :label="__('Khách đã thanh toán')" id="da_thanh_toan"
                                v-model="form.da_thanh_toan" readonly/>
                            <GField :label="__('Loại khách hàng')" for="loai_khach_hang">
                                <span>{{ form.nguoiGui.loai_khach_hang }}</span>
                            </GField>
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span v-if="role === 'admin'">{{ form.nguoiGui.so_dien_thoai }}</span>
                                <span v-else>{{ form.nguoiGui.phone }}</span>
                            </GField>

                            <GField :label="__('Địa chỉ')" for="dia_chi">
                                <span>{{ form.nguoiGui.dia_chi }} </span>
                            </GField>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người nhận</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người nhận')">
                                <span>{{ form.nguoiNhan.ten }}</span>
                            </GField>
                            <GSwitch :label="__('Khách đã nhận được hàng')" id="da_nhan_hang"
                                v-model="form.da_nhan_hang" readonly />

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
                        <div class="grid-col-3">
                            <button class="button is-primary btn-print float-end " @click.prevent="printLabel">
                                {{ __('In Label') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printBill">
                                {{ __('In Bill') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printDebit">
                                {{ __('In Debit') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printInvoice">
                                {{ __('In Invoice') }}</button>
                        </div><br>
                        <template #title>{{ formTitle }}</template>
                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Ngày tạo đơn')">
                                <span>{{ form.ngay_tao }}</span>
                            </GField>

                        </div>

                        <GField :label="__('Tên mặt hàng')">
                            <span>{{ form.ten_mat_hang }}</span>
                        </GField>
                        <GField :label="__('Ghi chú')" for="ghi_chu" :error="form.errors.ghi_chu">
                            <span>{{ form.ghi_chu }}</span>
                        </GField>
                        <GField :label="__('Tình trạng hiện tại')">
                            <span>{{ form.tinh_trang_hien_tai }}</span>
                        </GField>

                        <GoiHangEdit :don-hang="donHang" :goi-hang="form.goiHangs" :type="typeGoiHang"
                            :gross-weight="form.gross_weight" :gia-tri-tinh="form.dichVu.gia_tri_tinh"
                            :locked="form.locked_at">
                        </GoiHangEdit>

                        <MatHangEdit :don-hang="donHang" :mat-hang="form.matHangs" :mat-hang-ids="matHangIds"
                            :don-vi-mat-hang="donViMatHang" :dia-diem-ids="diaDiemIds" :locked="form.locked_at">
                        </MatHangEdit>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Số vận đơn nội bộ')">
                                <span>{{ form.so_van_don_noi_bo }}</span>
                            </GField>
                            <GField :label="__('Số vận đơn chuyển tiếp')">
                                <span>{{ form.so_van_don_chuyen_tiep }}</span>
                            </GField>
                        </div>

                        <GField :label="__('Mã giao hàng nội địa')">
                            <span>{{ form.ma_noi_dia }}</span>
                        </GField>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Thời gian giao hàng dự kiến')">
                               <span>{{ form.thoi_gian_giao_du_kien }}</span>
                            </GField>

                            <GField :label="__('Địa điểm đến')">
                                <span>{{ form.dia_diem_den }}</span>
                            </GField>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3">
                            <GField :label="__('Đối tác')">
                                <span>{{ form.doi_tac }}</span>
                            </GField>
                            <GField :label="__('Dịch vụ')">
                                <span>{{ form.dichVu.ten_dich_vu }}</span>
                            </GField>

                            <GField :label="__('Chi nhánh')" for="chi_nhanh">
                                <span>{{ form.dichVu.chi_nhanh }}</span>
                            </GField>
                        </div>
                        <div class="grid md:grid-cols-2 gap-3">
                            <div>
                                <GField :label="__('Chargeable Weight (KG)')">
                                    <span>{{ parseFloat(form.chargeable_weight).toLocaleString('vi-VN') }}</span>
                                </GField>
                                <!-- <button type="submit" class="button btn-donhang is-secondary"
                                    @click.prevent="tinhhoahong">Tính hoa
                                    hồng</button> -->
                            </div>
                            <GField :label="__('Đơn giá')" for="don_gia" :error="form.errors.don_gia">
                               <span>{{ parseFloat(form.don_gia).toLocaleString('vi-VN') }}</span>
                            </GField>
                        </div>

                        <div class="mt-4">
                            <strong>*Đơn vị tính VNĐ</strong>
                        </div>
                        <div class="grid md:grid-cols-6 gap-3">
                            <GField :label="__('Cước bán')">
                                <span>{{ form.cuoc_ban.toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Cước bán lẻ')">
                                <span>{{ parseFloat(form.cuoc_ban_le).toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Phụ thu')">
                                <span>{{ form.phu_thu.toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Cước lalamove')">
                                <span>{{ form.cuoc_lalamove.toLocaleString('vi-VN') }}</span>
                            </GField>

                            <GField :label="__('Hoa hồng (%)')">
                                <span>{{ form.hoa_hong }}</span>
                            </GField>

                            <GField :label="__('Thưởng theo hoa hồng')">
                                <span>{{ parseFloat(form.thuong_hoa_hong).toLocaleString('vi-VN') }}</span>
                            </GField>
                        </div>
                        <div class="grid md:grid-cols-6 gap-3">
                            <GField :label="__('Giảm giá')">
                                <span>{{ parseFloat(form.giam_gia).toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('VAT (%)')">
                                <span>{{ parseFloat(form.vat).toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Tổng cước bán VAT')">
                                <span>{{ tongcuocbanVAT.toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Tiền thu bị thiếu')" v-if="role === 'admin'">
                                <span>{{ form.tien_thu_thieu.toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField :label="__('Cước đền bù')">
                                <span>{{ form.cuoc_den_bu.toLocaleString('vi-VN') }}</span>
                            </GField>
                            <GField v-if="role === 'admin'" :label="__('Cước đại lý')">
                                <span>{{ form.cuoc_dai_ly.toLocaleString('vi-VN') }}</span>
                            </GField>
                        </div>
                        <div class="grid md:grid-cols-4 gap-3 mt-2">
                            <GSwitch :label="__('Yêu cầu xuất hóa đơn')" id="can_xuat_don"
                                v-model="form.can_xuat_don" readonly/>
                            <GSwitch :label="__('Đơn hàng bị lỗ')" id="don_hang_loi" v-model="form.don_hang_loi" readonly/>
                            <GSwitch :label="__('Đơn hàng giảm giá')" id="don_giam_gia" v-model="form.don_giam_gia" readonly/>
                            <GField :label="__('Lợi nhuận')" for="loi_nhuan" :error="form.errors.loi_nhuan"
                                v-if="role === 'admin'">
                                <span>{{ parseFloat(form.loi_nhuan).toLocaleString('vi-VN') }}</span>
                            </GField>
                        </div>

                        <LichSuDonHangEdit :don-hang="donHang" :tinh-trang="form.tinhTrangs"
                            :tinh-trang-ids="tinhTrangIds" :locked="form.locked_at">
                        </LichSuDonHangEdit>

                        <button v-if="role === 'admin'" type="submit" class="button btn-donhang is-secondary" @click="openLock">
                            {{ __('Mở khóa') }}</button>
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
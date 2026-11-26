<script setup>
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GCard from '@/Components/GCard.vue';
import GRadioBox from '@/Components/GForms/GRadioBox.vue';
import GDialog from '@/Components/GDialog.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GoiHangCreate from '../GoiHang/GoiHangCreate.vue';
import MatHangCreate from '../MatHang/MatHangCreate.vue';
import LichSuDonHangCreate from '../LichSuDonHang/LichSuDonHangCreate.vue';
import GTextarea from '@/Components/GForms/GTextarea.vue';
import GCheckbox from '@/Components/GForms/GCheckbox.vue';

const props = defineProps([
    'donHang',
    'tinhTrangIds',
    'matHangIds',
    'diaDiemIds',
    'nguoiGuiIds',
    'nguoiNhanIds',
    'adminIds',
    'doiTacIds',
    'dichVuIds',
    'pageTitle',
    'formTitle',
    'breadcrumb',
    'routes',
    'resourceName',
    'khachHangNew',
    'loaiKH',
    'donViMatHang',
    'typeGoiHang',
    'nguonKhachHang',
    'role',
]);
const form = useForm({
    ...props.donHang,
});
const typeCreateInKhachHang = ref(null);

function selectItemNB() {
    let id = form.nguoi_ban_hang_id;

    axios.get(route('backend.thongtinnguoi.findInDonHang', id))
        .then((response) => {
            let cat = response.data;
            form.nguoi_ban_hang_id = cat.id;
            form.nguoiBan.phone = cat.phone;
            form.nguoiBan.so_dien_thoai = cat.so_dien_thoai;
        });
}
function selectItemNG(item) {
    form.nguoi_gui_id = item.id;
    form.nguoiGui.dia_chi = item.dia_chi;
    form.nguoiGui.ten = item.ten;
    form.nguoiGui.phone = item.phone;
    form.nguoiGui.so_dien_thoai = item.so_dien_thoai;

    form.nguon_khach_hang = item.nguon_khach_hang;
}

function selectItemNgN(item) {
    form.nguoi_nhan_id = item.id;
    form.nguoiNhan.ten = item.ten;
    form.nguoiNhan.quoc_gia = item.quoc_gia;
    form.nguoiNhan.dia_chi = item.dia_chi;
    form.nguoiNhan.phone = item.phone;
    form.nguoiNhan.so_dien_thoai = item.so_dien_thoai;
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

const setStatus = (status) => {
    submit(status);
}

const submit = (status) => {
    form.post(route(props.routes.store, status), {
        onSuccess: () => {
            form.defaults(props.donHang);
            form.reset();
        },
    });
}
// modal
const formNewKH = useForm({
    ...props.khachHangNew,
});
const formDialog = ref(null);

function openCreateFormModalNG() {
    typeCreateInKhachHang.value = 'Gui';
    formNewKH.type = 'khachHang';
    formNewKH.nguoi_gui = true;
    formDialog.value.showModal();
}
function openCreateFormModalNgN() {
    typeCreateInKhachHang.value = 'Nhan';
    formNewKH.type = 'khachHang';
    formNewKH.nguoi_nhan = true;
    formDialog.value.showModal();
}

function cancelForm() {
    formDialog.value.close();
    formNewKH.reset();
}

function submitForm() {
    axios.post(route('backend.donhang.store-khach-hang'), {
        ...formNewKH
    })
        .then((response) => {
            let cat = response.data;
            if (typeCreateInKhachHang.value == 'Gui' || cat.nguoi_gui == true) {
                form.nguoi_gui_id = cat.id;
                form.nguoiGui.ten = cat.ten;
                form.nguoiGui.dia_chi = cat.dia_chi;
                form.nguoiGui.so_dien_thoai = cat.so_dien_thoai;
                form.nguoiGui.phone = cat.phone;

                form.nguon_khach_hang = cat.nguon_khach_hang;
            }

            if (typeCreateInKhachHang.value == 'Nhan' || cat.nguoi_nhan == true) {
                form.nguoi_nhan_id = cat.id;
                form.nguoiNhan.ten = cat.ten;
                form.nguoiNhan.quoc_gia = cat.quoc_gia;
                form.nguoiNhan.dia_chi = cat.dia_chi;
                form.nguoiNhan.phone = cat.phone;
                form.nguoiNhan.so_dien_thoai = cat.so_dien_thoai;
            }
            formNewKH.reset();
            formDialog.value.close();
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                const errors = error.response.data.errors;
                formNewKH.errors = Object.fromEntries(
                    Object.entries(errors).map(([key, value]) => [key, value[0]])
                );
            } else {
                console.error('An unexpected error occurred:', error);
            }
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
    const giamGia = parseFloat(form.giam_gia || 0);
    const cuocBanValue = parseFloat(cuocBan.value || 0);

    // Điều kiện để tính toán: có ít nhất một giá trị và cuoc_dai_ly > 0
    const shouldCalculate =
        (cuocBanValue || cuocDL || phuThu || cuocGrab || cuocBanLe || giamGia) &&
        cuocDL > 0;

    if (shouldCalculate) {
        const loiNhuan = parseFloat(
            tongcuocbanVAT.value - cuocDL - cuocGrab
        );
        form.loi_nhuan_gop_tong = loiNhuan;
        return loiNhuan;
    } else {
        form.loi_nhuan_gop_tong = 0;
        return 0;
    }

});

const tongcuocbanVAT = computed(() => {
    if (cuocBan.value || form.cuoc_dai_ly || form.phu_thu || form.cuoc_ban_le) {
        let phuThu = parseFloat(form.phu_thu || 0);
        let cuocBanLe = parseFloat(form.cuoc_ban_le || 0);
        let giamGia = parseFloat(form.giam_gia) || 0;
        let tongCuocBan = parseFloat(cuocBan.value + cuocBanLe + phuThu - giamGia);
        let vat = parseFloat(form.vat || 0);
        let tongCuocBanVAT = parseFloat(tongCuocBan * ((100 + vat) / 100));
        return tongCuocBanVAT;
    }
    return 0;
});

const buildMaNoiDia = (separator = ', ') => {
    if (!Array.isArray(form.goiHangs)) return ''

    return [...new Set(
        form.goiHangs
            .map(item => item?.ma_giao_noi_dia?.trim())
            .filter(code => code)
    )].join(separator)
}
watch(
    () => form.goiHangs.map(i => i.ma_giao_noi_dia),
    () => {
        form.ma_noi_dia = buildMaNoiDia()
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
                                :error="form.errors.nguoi_ban_hang_id" required>
                                <GSelect2 id="nguoi_ban_hang_id" v-model="form.nguoi_ban_hang_id" :options="adminIds"
                                    @select='selectItemNB' />
                            </GField>
                            <div v-if="selectItemNB">
                                <p v-if="form.nguoiBan.phone">Số điện thoại:
                                    <span v-if="role === 'admin'">{{ form.nguoiBan.so_dien_thoai }}</span>
                                    <span v-else>{{ form.nguoiBan.phone }}</span>
                                </p>
                            </div>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người gửi</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người gửi')" for="nguoi_gui_id" :error="form.errors.nguoi_gui_id"
                                required>
                                <GSelect2 id="nguoi_gui_id" v-model="form.nguoi_gui_id" autocomplete
                                    :search-url="route('backend.thongtinnguoi.searchKH')" @select='selectItemNG'
                                    creatable @create="openCreateFormModalNG" />
                            </GField>
                            <div v-if="form.nguoi_gui_id">
                                <strong>Tên: {{ form.nguoiGui.ten }}</strong>
                                <span>{{ form.nguoiGui.loai_khach_hang }}</span>
                                <p v-if="form.nguoiGui.phone">Số điện thoại:
                                    <span v-if="role === 'admin'">{{ form.nguoiGui.so_dien_thoai }}</span>
                                    <span v-else>{{ form.nguoiGui.phone }}</span>
                                </p>
                                <span v-if="form.nguoiGui.dia_chi">Địa chỉ: {{ form.nguoiGui.dia_chi }}</span>
                            </div>
                        </div>
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người nhận</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người nhận')" for="nguoi_nhan_id" :error="form.errors.nguoi_nhan_id"
                                required>
                                <GSelect2 id="nguoi_nhan_id" v-model="form.nguoi_nhan_id" autocomplete
                                    :search-url="route('backend.thongtinnguoi.searchKH')" @select='selectItemNgN'
                                    creatable @create="openCreateFormModalNgN" />
                            </GField>
                            <div v-if="form.nguoi_nhan_id">
                                <strong>Tên: {{ form.nguoiNhan.ten }}</strong>
                                <p v-if="form.nguoiNhan.phone">Số điện thoại:
                                    <span v-if="role === 'admin'">{{ form.nguoiNhan.so_dien_thoai }}</span>
                                    <span v-else>{{ form.nguoiNhan.phone }}</span>
                                </p>
                                <p v-if="form.nguoiNhan.dia_chi">Địa chỉ: {{ form.nguoiNhan.dia_chi }}</p>
                                <p v-if="form.nguoiNhan.quoc_gia">Quốc gia: {{ form.nguoiNhan.quoc_gia }}</p>
                            </div>
                        </div>
                    </GCard>
                </div>
                <div class="md:col-span-3">
                    <GCard>
                        <template #title>{{ formTitle }}</template>

                        <GField :label="__('Ngày tạo đơn')" for="ngay_tao" :error="form.errors.ngay_tao" class="w-1/4"
                            required>
                            <GDatepicker v-model="form.ngay_tao" :enable-time="true"></GDatepicker>
                        </GField>
                        <GField :label="__('Tên mặt hàng')" for="ten_mat_hang" :error="form.errors.ten_mat_hang"
                            required>
                            <GTextInput id="ten_mat_hang" v-model="form.ten_mat_hang" />
                        </GField>
                        <GField :label="__('Ghi chú')" for="ghi_chu" :error="form.errors.ghi_chu">
                            <GTextInput id="ghi_chu" v-model="form.ghi_chu" />
                        </GField>

                        <GField :label="__('Nguồn khách hàng')" for="nguon_khach_hang" :error="form.errors.nguon_khach_hang">
                            <GSelect2 id="nguon_khach_hang" v-model="form.nguon_khach_hang" :options="nguonKhachHang" :placeholder="'Chọn'"/>
                        </GField>

                        <GoiHangCreate :don-hang="donHang" :goi-hang="form.goiHangs" :type="typeGoiHang"
                            :gia-tri-tinh="form.dichVu.gia_tri_tinh" @update:cw="form.chargeable_weight = $event">
                        </GoiHangCreate>

                        <MatHangCreate :don-hang="donHang" :mat-hang="form.matHangs" :mat-hang-ids="matHangIds"
                            :don-vi-mat-hang="donViMatHang" :dia-diem-ids="diaDiemIds">
                        </MatHangCreate>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Số vận đơn nội bộ')" for="so_van_don_noi_bo"
                                :error="form.errors.so_van_don_noi_bo">
                                <span>{{ form.so_van_don_noi_bo }}</span>
                            </GField>
                            <GField :label="__('Số vận đơn chuyển tiếp')" for="so_van_don_chuyen_tiep"
                                :error="form.errors.so_van_don_chuyen_tiep">
                                <GTextarea id="so_van_don_chuyen_tiep" v-model="form.so_van_don_chuyen_tiep" />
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

                            <GField :label="__('Địa điểm đến')" for="dia_diem_den_id"
                                :error="form.errors.dia_diem_den_id" required>
                                <GSelect id="dia_diem_den_id" v-model="form.dia_diem_den_id" :options="diaDiemIds" />
                            </GField>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3">
                            <GField :label="__('Đối tác')" for="doi_tac_id" :error="form.errors.doi_tac_id" required>
                                <GSelect id="doi_tac_id" :placeholder="__('Chọn đối tác')" :options="doiTacIds"
                                    v-model="form.doi_tac_id" />
                            </GField>
                            <GField :label="__('Dịch vụ')" for="dich_vu_id" :error="form.errors.dich_vu_id" required>
                                <GSelect id="dich_vu_id" :placeholder="__('Chọn dịch vụ')" :options="dichVuIds"
                                    v-model="form.dich_vu_id" @change='selectItemDV' />
                            </GField>

                            <GField :label="__('Chi nhánh')" for="chi_nhanh">
                                <GTextInput id="chi_nhanh" v-model="form.dichVu.chi_nhanh" readonly />
                            </GField>
                        </div>
                        <!-- 1. THÔNG TIN TÍNH CƯỚC -->
                        <div style="margin-top: 10px;">
                            <strong>Thông tin tính cước</strong>

                            <div class="grid md:grid-cols-6 gap-3 mt-2">
                                <GField :label="__('Chargeable Weight (KG)')"
                                    for="chargeable_weight"
                                    :error="form.errors.chargeable_weight">
                                    <GNumberInput
                                        id="chargeable_weight"
                                        v-model="form.chargeable_weight"
                                        readonly
                                    />
                                </GField>

                                <GField :label="__('Đơn giá (VNĐ/KG)')"
                                    for="don_gia"
                                    :error="form.errors.don_gia">
                                    <GNumberInput id="don_gia" v-model="form.don_gia" />
                                </GField>

                                <GField :label="__('Cước bán theo đơn giá')">
                                    <span>{{ cuocBan.toLocaleString('vi-VN') }}</span>
                                </GField>

                                <GField :label="__('Cước bán lẻ')"
                                    for="cuoc_ban_le"
                                    :error="form.errors.cuoc_ban_le">
                                    <GNumberInput id="cuoc_ban_le" v-model="form.cuoc_ban_le" />
                                </GField>
                            </div>
                        </div>

                        <!-- 2. CƯỚC BÁN KHÁCH HÀNG -->
                        <div style="margin-top: 10px;">
                            <strong>Chi phí khách hàng</strong>
                            <span class="text-sm text-gray-500 ml-2">(*Đơn vị tính VNĐ)</span>

                            <div class="grid md:grid-cols-6 gap-3 mt-2">

                                <GField :label="__('Phụ thu')"
                                    for="phu_thu"
                                    :error="form.errors.phu_thu">
                                    <GNumberInput id="phu_thu" v-model="form.phu_thu" />
                                </GField>

                                <GField :label="__('Giảm giá')"
                                    for="giam_gia"
                                    :error="form.errors.giam_gia">
                                    <GNumberInput id="giam_gia" v-model="form.giam_gia" />
                                </GField>

                                <GField :label="__('VAT (%)')"
                                    for="vat"
                                    :error="form.errors.vat">
                                    <GNumberInput id="vat" v-model="form.vat" />
                                </GField>

                                <GField :label="__('TỔNG CƯỚC BÁN')">
                                    <strong>{{ tongcuocbanVAT.toLocaleString('vi-VN') }}</strong>
                                </GField>
                            </div>
                        </div>

                        <!-- 3. CHI PHÍ VÀ PHÁT SINH -->
                        <div style="margin-top: 10px;">
                            <strong>Chi phí công ty</strong>

                            <div class="grid md:grid-cols-6 gap-3 mt-2">
                                <GField :label="__('Chi phí khác (công ty)')" for="cuoc_lalamove"
                                    :error="form.errors.cuoc_lalamove">
                                    <GNumberInput id="cuoc_lalamove" v-model="form.cuoc_lalamove" />
                                </GField>

                                <GField :label="__('Cước đại lý')" for="cuoc_dai_ly"
                                    :error="form.errors.cuoc_dai_ly" v-if="role === 'admin'">
                                    <GNumberInput id="cuoc_dai_ly" v-model="form.cuoc_dai_ly" />
                                </GField>

                                <GField :label="__('Cước đền bù')" for="cuoc_den_bu"
                                    :error="form.errors.cuoc_den_bu">
                                    <GNumberInput id="cuoc_den_bu" v-model="form.cuoc_den_bu" />
                                </GField>

                                <GField :label="__('Tiền thu bị thiếu')" for="tien_thu_thieu"
                                    :error="form.errors.tien_thu_thieu" v-if="role === 'admin'">
                                    <GNumberInput id="tien_thu_thieu" v-model="form.tien_thu_thieu" />
                                </GField>
                            </div>
                        </div>

                         <!-- 5. KẾT QUẢ LỢI NHUẬN -->
                        <div class="mt-4" v-if="role === 'admin'" style="margin-top: 10px; margin-bottom: 10px; ">
                            <strong>Kết quả lợi nhuận</strong>

                            <div class="grid md:grid-cols-6 gap-3 mt-2">
                                <GField :label="__('LN gộp')">
                                    <span>{{ loinhuan.toLocaleString('vi-VN') }}</span>
                                </GField>
                            </div>
                        </div>

                        <LichSuDonHangCreate :don-hang="donHang" :tinh-trang="form.tinhTrangs"
                            :tinh-trang-ids="tinhTrangIds">
                        </LichSuDonHangCreate>

                        <button type="button" class="button btn-donhang is-primary me-2" @click="setStatus('default')">
                            {{ __('Tạo đơn hàng') }}</button>

                        <!-- <button type="button" class="button btn-donhang is-secondary" @click="setStatus('draft')">
                            {{ __('Tạo đơn nháp') }}</button> -->
                    </GCard>
                </div>
            </div>
        </GForm>
    </AppLayout>

    <GDialog ref="formDialog">
        <template #title>Tạo mới Khách Hàng</template>
        <template #content>
            <GForm id="formEdit" @submit="submitForm" class="overflow-y-auto" style="height: 60vh;">
                <input type="hidden" v-model="formNewKH.type">
                <GField :label="__('Tên')" for="ten" :error="formNewKH.errors.ten" required>
                    <GTextInput id="ten" v-model="formNewKH.ten" />
                </GField>
                <GField :label="__('Số điện thoại')" for="so_dien_thoai" :error="formNewKH.errors.so_dien_thoai">
                    <GTextInput id="so_dien_thoai" v-model="formNewKH.so_dien_thoai" />
                </GField>
                <GField :label="__('Loại khách hàng')" for="loai_khach_hang" :error="formNewKH.errors.loai_khach_hang"
                    required>
                    <GRadioBox id="loai_khach_hang" :options="loaiKH" option-list-class="grid lg:grid-cols-3 gap-2"
                        v-model="formNewKH.loai_khach_hang" />
                </GField>
                <div class="grid md:grid-cols-2 gap-3">
                    <GCheckbox v-if="typeCreateInKhachHang == 'Gui'" v-model="formNewKH.nguoi_nhan"
                        :label="__('Cũng là người nhận')" />
                    <GCheckbox v-if="typeCreateInKhachHang == 'Nhan'" v-model="formNewKH.nguoi_gui"
                        :label="__('Cũng là người gửi')" />
                </div>
                <GField :label="__('Nguồn khách hàng')" for="nguon_khach_hang" :error="formNewKH.errors.nguon_khach_hang">
                    <GSelect2 id="nguon_khach_hang" v-model="formNewKH.nguon_khach_hang" :options="nguonKhachHang"
                        :placeholder="'Chọn'" />
                </GField>
                <GField :label="__('Địa chỉ')" for="dia_chi" :error="formNewKH.errors.dia_chi" required>
                    <GTextInput id="dia_chi" v-model="formNewKH.dia_chi" />
                </GField>
                <div class="grid md:grid-cols-2 gap-3">
                    <GField :label="__('State')" for="state" :error="formNewKH.errors.state">
                        <GTextInput id="state" v-model="formNewKH.state" />
                    </GField>
                    <GField :label="__('Post code')" for="post_code" :error="formNewKH.errors.post_code">
                        <GTextInput id="post_code" v-model="formNewKH.post_code" />
                    </GField>
                </div>
                <GField :label="__('Quốc gia')" for="dia_diem_id" :error="formNewKH.errors.dia_diem_id" required>
                    <GSelect id="dia_diem_id" v-model="formNewKH.dia_diem_id" :options="diaDiemIds" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button type="submit" form="form-create-option" class="button is-primary" @click="submitForm">Tạo
                mới</button>
            <button type="button" class="button" @click="cancelForm">Hủy</button>
        </template>
    </GDialog>
</template>

<style scoped>
.btn-donhang {
    margin-top: 10px;
}
</style>
<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GCard from '@/Components/GCard.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GoiHangEdit from '../GoiHang/GoiHangEdit.vue';
import MatHangEdit from '../MatHang/MatHangEdit.vue';
import { watch } from 'vue';
import axios from 'axios';
import GTextarea from '@/Components/GForms/GTextarea.vue';
import GDialog from '@/Components/GDialog.vue';
import GRadioBox from '@/Components/GForms/GRadioBox.vue';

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
    'loaiKH',
    'khachHangNew',
    'nguonKhachHang',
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
function printSPM() {
    form.transform((data) => data)
        .post(route('backend.donhang.print_spm'), {
            onFinish: () => {
                form.transform((data) => data)
            },
        })
}

function printCongVan() {
    form.transform((data) => data)
        .post(route('backend.donhang.print_cong_van'), {
            onFinish: () => {
                form.transform((data) => data)
            },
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
const typeCreateInKhachHang = ref(null);
const formNewKH = useForm({
    ...props.khachHangNew,
});
const formDialog = ref(null);
function openCreateFormModalNgN() {
    typeCreateInKhachHang.value = 'Nhan';
    formNewKH.type = 'khachHang';
    formNewKH.nguoi_nhan = true;
    formDialog.value.showModal();
}

function submitForm() {
    axios.post(route('backend.donhang.store-khach-hang'), {
        ...formNewKH
    })
        .then((response) => {
            let cat = response.data;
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
                        <template #title>Thông tin người gửi (Đại Lý)</template>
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
                                    :search-url="route('backend.thongtinnguoi.searchKHByDL', form.dai_ly_user_id)" @select='selectItemNgN' creatable @create="openCreateFormModalNgN"/>
                            </GField>

                            <GField :label="__('Tên người nhận')">
                                <span>{{ form.nguoiNhan.ten  }}</span>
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
                        <div class="grid-col-3">
                            <button class="button is-primary btn-print float-end " @click.prevent="printSPM">
                                {{ __('In SPM') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printCongVan">
                                {{ __('In Công Văn') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printBill">
                                {{ __('In Bill') }}</button>
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printInvoice">
                                {{ __('In Invoice') }}</button>
                            
                        </div><br>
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
                        <GField :label="__('Nguồn khách hàng')" for="nguon_khach_hang"
                            :error="form.errors.nguon_khach_hang">
                            <GSelect2 id="nguon_khach_hang" v-model="form.nguon_khach_hang" :options="nguonKhachHang"
                                :placeholder="'Chọn'" />
                        </GField>
                        <GField :label="__('Tình trạng hiện tại')" for="tinh_trang_hien_tai"
                            :error="form.errors.tinh_trang_hien_tai">
                            <GTextInput id="tinh_trang_hien_tai" v-model="form.tinh_trang_hien_tai" readonly />
                        </GField>

                        <GoiHangEdit :don-hang="donHang" :goi-hang="form.goiHangs" :type="typeGoiHang"
                            :gross-weight="form.gross_weight" :gia-tri-tinh="form.dichVu.gia_tri_tinh" ref="tableListGH"
                            @update:cw="form.chargeable_weight = $event">
                        </GoiHangEdit>

                        <MatHangEdit :don-hang="donHang" :mat-hang="form.matHangs" :mat-hang-ids="matHangIds"
                            :don-vi-mat-hang="donViMatHang" :dia-diem-ids="diaDiemIds" :role="role" ref="tableListMH">
                        </MatHangEdit>

                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Số vận đơn nội bộ')" for="so_van_don_noi_bo"
                                :error="form.errors.so_van_don_noi_bo">
                                <GTextInput id="so_van_don_noi_bo" v-model="form.so_van_don_noi_bo" readonly />
                            </GField>
                            <GField :label="__('Mã giao hàng nội địa')" for="ma_noi_dia" :error="form.errors.ma_noi_dia">
                            <GTextarea id="ma_noi_dia" v-model="form.ma_noi_dia" readonly />
                        </GField>
                        </div>
                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Thời gian giao hàng dự kiến')" for="thoi_gian_giao_du_kien"
                                :error="form.errors.thoi_gian_giao_du_kien">
                                <GTextInput v-model="form.thoi_gian_giao_du_kien" readonly></GTextInput>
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
                                    <GNumberInput id="don_gia" v-model="form.don_gia" readonly />
                                </GField>

                                <GField :label="__('Cước bán theo đơn giá')">
                                    <span>{{ cuocBan.toLocaleString('vi-VN') }}</span>
                                </GField>

                                <GField :label="__('Cước bán lẻ')"
                                    for="cuoc_ban_le"
                                    :error="form.errors.cuoc_ban_le">
                                    <GNumberInput id="cuoc_ban_le" v-model="form.cuoc_ban_le" readonly/>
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
                                    <GNumberInput id="phu_thu" v-model="form.phu_thu" readonly />
                                </GField>

                                <GField :label="__('Giảm giá')"
                                    for="giam_gia"
                                    :error="form.errors.giam_gia">
                                    <GNumberInput id="giam_gia" v-model="form.giam_gia" readonly/>
                                </GField>

                                <GField :label="__('VAT (%)')"
                                    for="vat"
                                    :error="form.errors.vat">
                                    <GNumberInput id="vat" v-model="form.vat" readonly/>
                                </GField>

                                <GField :label="__('TỔNG CƯỚC BÁN')">
                                    <strong>{{ tongcuocbanVAT.toLocaleString('vi-VN') }}</strong>
                                </GField>
                            </div>
                        </div>

                        <button type="submit" class="button btn-donhang is-primary " @click.prevent="submit">
                            {{ __('Lưu lại') }}</button>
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
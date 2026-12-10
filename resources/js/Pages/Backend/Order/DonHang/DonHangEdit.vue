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
import FileGallery from './Partials/FileGallery.vue';

const props = defineProps([
    'donHang',
    'tinhTrangIds',
    'matHangIds',
    'diaDiemIds',
    'doiTacIds',
    'dichVuIds',
    'nguoiGuiIds',
    'nguoiNhanIds',
    'adminIds',
    'pageTitle',
    'formTitle',
    'breadcrumb',
    'routes',
    'resourceName',
    'donViMatHang',
    'typeGoiHang',
    'nguonKhachHang',
    'role',
    'time',
]);
const tableList = ref(null);
const tableListMH = ref(null);
const tableListGH = ref(null);
const isPrint = ref(false);
const printType = ref(null);
const senderGallery = ref(null);
const documentGallery = ref(null);
const vatGallery = ref(null);

const form = useForm({
    ...props.donHang
});

function selectItemNB() {
    let id = form.nguoi_ban_hang_id;

    axios.get(route('backend.thongtinnguoi.findInDonHang', id))
        .then((response) => {
            let cat = response.data;
            form.nguoi_ban_hang_id = cat.id;
            form.nguoiBan.ten = cat.ten;
            form.nguoiBan.phone = cat.phone;
            form.nguoiBan.so_dien_thoai = cat.so_dien_thoai;
        });
}
function selectItemNG(item) {
    form.nguoi_gui_id = item.id;
    form.nguoiGui.id = item.id;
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

function tinhhoahong() {
    let cuocBan = 0;
    if (form.cuoc_ban > 0) {
        cuocBan = form.cuoc_ban;
    } else if (form.cuoc_ban_le > 0) {
        cuocBan = form.cuoc_ban_le;
    }
    let weight = form.chargeable_weight;
    let donGiamGia = form.don_giam_gia;
    let donLoi = form.don_hang_loi;
    let donGioiThieu = form.don_gioi_thieu;
    let dichVuId = form.dich_vu_id;

    axios.get(route('backend.donhang.tinhHoaHong', { weight, cuocBan, donGiamGia, donLoi, donGioiThieu, dichVuId }))
        .then((response) => {
            let cat = response.data;
            form.thuong_hoa_hong = parseFloat(cat.thuong);
            form.hoa_hong = parseFloat(cat.hoaHong);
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
    const giamGia = parseFloat(form.giam_gia || 0);
    const cuocBanValue = parseFloat(cuocBan.value || 0);

    const shouldCalculate =
        (cuocBanValue || cuocDL || phuThu || cuocGrab || cuocBanLe || cuocDenBu || giamGia) &&
        cuocDL > 0;

    if (shouldCalculate) {
        const loiNhuan = parseFloat(
            tongcuocbanVAT.value - cuocDL - cuocDenBu - cuocGrab
        );
        form.loi_nhuan_gop_tong = loiNhuan;
        return loiNhuan;
    } else {
        form.loi_nhuan_gop_tong = 0;
        return 0;
    }
});

const loinhuanTruHH = computed(() => {
    const tienHoaHong = parseFloat(form.thuong_hoa_hong || 0);
    const cuocDL = parseFloat(form.cuoc_dai_ly || 0);

    if (tienHoaHong && cuocDL > 0) {
        const loinhuanTruHH = parseFloat(loinhuan.value - tienHoaHong);
        form.loi_nhuan = loinhuanTruHH;
        return loinhuanTruHH;
    };
    return loinhuan.value;
});

const tongcuocbanVAT = computed(() => {
    if (cuocBan.value || form.cuoc_dai_ly || form.phu_thu || form.cuoc_ban_le) {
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

const tySuatLoiNhuan = computed(() => {
    if (tongcuocbanVAT.value > 0) {
        const tySuat = (loinhuan.value / tongcuocbanVAT.value) * 100;
        const ketQua = Number(tySuat.toFixed(2));

        form.ty_suat_loi_nhuan = ketQua;
        return ketQua;
    }

    form.ty_suat_loi_nhuan = 0;
    return 0;
});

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

function printLabel() {
    form.transform((data) => data)
        .post(route('backend.donhang.print_label'), {
            onFinish: () => {
                form.transform((data) => data)
            },
        })
}

function printBill() {
    form.transform((data) => data)
        .post(route('backend.donhang.print_bill'), {
            onFinish: () => {
                form.transform((data) => data)
            },
        })
}

function printDebit() {
    preparePrint('debit');

    form.transform((data) => data)
        .post(route('backend.donhang.print_debit'), {
            onFinish: () => {
                setTimeout(resetTitle, 800);
                form.transform((data) => data)
            },
        })
}

function printInvoice() {
    preparePrint('invoice');

    form.transform((data) => data)
        .post(route('backend.donhang.print_invoice'), {
            onFinish: () => {
                setTimeout(resetTitle, 800);
                form.transform((data) => data)
            },
        })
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
    form.transform((data) => ({
        ...data,
        _method: 'put',
    }))
        .post(route(props.routes.update, form.id), {
            forceFormData: true,

            onError: (errors) => {
                console.log('Lỗi validation:', errors);
            },

            onSuccess: () => {
                form.defaults(props.donHang);
                form.reset();
                tableList.value.reset();
                tableListMH.value.reset();
                tableListGH.value.reset();
            },
        });
}

function submitDonHang() {
    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(route('backend.donhang.update_draft', form.id), {
        forceFormData: true,

        onSuccess: () => {
            form.defaults(props.donHang);
            form.reset();

            tableList.value.reset();
            tableListMH.value.reset();
            tableListGH.value.reset();
        },

        onFinish: () => {
            // Đưa transform về trạng thái mặc định
            form.transform((data) => data);
        },
    });
}

function lockDonHang() {
    form.get(route('backend.donhang.lock', form.id), {
        onSuccess: () => {
            form.defaults(props.donHang)
            form.reset();
            tableList.value.reset();
            tableListMH.value.reset();
            tableListGH.value.reset();
        }
    });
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
                                <GSelect2 id="nguoi_ban_hang_id" v-model="form.nguoi_ban_hang_id" :options="adminIds"
                                    @select='selectItemNB' />
                            </GField>
                            <strong class="pt-3">Tên: {{ form.nguoiBan.ten }}</strong>
                            <GSwitch :label="__('Đã thanh toán cho đại lý')" id="da_thanh_toan_dai_ly"
                                v-model="form.da_thanh_toan_dai_ly" />
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span v-if="role === 'admin'">{{ form.nguoiBan.so_dien_thoai }}</span>
                                <span v-else>{{ form.nguoiBan.phone }}</span>
                            </GField>
                            <button type="button" class="btn btn-sm px-2 py-1 fw-medium text-white border-0"
                                style="background-color: #EE5C1E; border-radius: 10px;"
                                @click="documentGallery?.open()">
                                <i :class="form.document_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
                                {{ form.document_photos?.length ? __('Xem ảnh/file') : __('Thêm ảnh/file') }}
                            </button>
                        </div>
                        <FileGallery ref="documentGallery" v-model:photos="form.document_photos"
                            :title="__('Ảnh chuyển khoản đối tác')" :photos="form.document_photos || []"
                            :photo-urls="form.document_photo_urls || []" :add-file-url="route('backend.donhang.media.store',
                                {
                                    item: form.id,
                                    collection: 'document',
                                }
                            )" :remove-file-url="route('backend.donhang.media.destroy',
                                {
                                    item: form.id,
                                    collection: 'document',
                                }
                            )
                                " @uploaded="handleDocumentUploaded" @deleted="handleDocumentDeleted" />

                    </GCard>
                    <GCard>
                        <template #title>Thông tin người gửi</template>
                        <GField :label="__('Tên người gửi')" for="nguoi_gui_id" :error="form.errors.nguoi_gui_id">
                            <GSelect2 id="nguoi_gui_id" v-model="form.nguoi_gui_id" autocomplete
                                :search-url="route('backend.thongtinnguoi.searchKH')" @select='selectItemNG' />
                        </GField>
                        <div v-if="form.nguoi_gui_id" class="space-y-2">

                            <strong class="pt-3">Tên: {{ form.nguoiGui.ten }}</strong>
                            <GSwitch :label="__('Khách đã thanh toán')" id="da_thanh_toan"
                                v-model="form.da_thanh_toan" />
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

                        <div v-if="form.dai_ly_id" class="space-y-2">
                            <GField :label="__('Tên đại lý')">
                                <span>{{ form.daiLy.ten_dai_ly }}</span>
                            </GField>
                            <GField :label="__('Tên người đại diện')">
                                <span>{{ form.daiLy.ten_nguoi_dai_dien }}</span>
                            </GField>
                            <GField :label="__('Số điện thoại')" for="phone">
                                <span>{{ form.daiLy.phone }}</span>
                            </GField>
                            <GField :label="__('Địa chỉ')" for="dia_chi">
                                <span>{{ form.daiLy.dia_chi }}</span>
                            </GField>
                            <GSwitch :label="__('Khách đã thanh toán')" id="da_thanh_toan"
                                v-model="form.da_thanh_toan" />
                        </div>
                        <button type="button" class="btn btn-sm px-2 py-1 fw-medium text-white border-0"
                            style="background-color: #EE5C1E; border-radius: 10px;" @click="senderGallery?.open()">
                            <i :class="form.sender_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
                            {{ form.sender_photos?.length ? __('Xem ảnh/file') : __('Thêm ảnh/file') }}
                        </button>
                        <FileGallery ref="senderGallery" v-model:photos="form.sender_photos"
                            :title="__('Ảnh chuyển khoản thanh toán')" :photos="form.sender_photos || []"
                            :photo-urls="form.sender_photo_urls || []" :add-file-url="route('backend.donhang.media.store',
                                {
                                    item: form.id,
                                    collection: 'sender',
                                }
                            )" :remove-file-url="route('backend.donhang.media.destroy',
                                {
                                    item: form.id,
                                    collection: 'sender',
                                }
                            )
                                " @uploaded="handleSenderUploaded" @deleted="handleSenderDeleted" />
                    </GCard>
                    <GCard>
                        <template #title>Thông tin người nhận</template>
                        <div class="space-y-2">
                            <GField :label="__('Tên người nhận')" for="nguoi_nhan_id"
                                :error="form.errors.nguoi_nhan_id">
                                <GSelect2 id="nguoi_nhan_id" v-model="form.nguoi_nhan_id" autocomplete
                                    :search-url="route('backend.thongtinnguoi.searchKH')" @select='selectItemNgN' />
                            </GField>
                            <strong>Tên: {{ form.nguoiNhan.ten }}</strong>
                            <GSwitch :label="__('Khách đã nhận được hàng')" id="da_nhan_hang"
                                v-model="form.da_nhan_hang" />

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
                            <button class="button is-primary btn-print float-end mr-1" @click.prevent="printLabel">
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
                            <GField :label="__('Ngày tạo đơn')" for="ngay_tao" :error="form.errors.ngay_tao">
                                <GDatepicker v-model="form.ngay_tao" :enable-time="true"></GDatepicker>
                            </GField>
                            <div class="flex flex-row items-end gap-5">
                                <GSwitch :label="__('Yêu cầu xuất hóa đơn')" id="can_xuat_don"
                                    v-model="form.can_xuat_don" />

                                <button v-if="form.can_xuat_don" type="button"
                                    class="btn btn-sm px-2 py-1 my-2 fw-medium text-white border-0"
                                    style="background-color: #EE5C1E; border-radius: 10px;" @click="vatGallery?.open()">
                                    <i :class="form.vat_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
                                    {{ form.vat_photos?.length ? __('Xem ảnh/file') : __('Thêm ảnh/file') }}
                                </button>
                                <FileGallery ref="vatGallery" v-model:photos="form.vat_photos"
                                    :title="__('Ảnh người nhận')" :photos="form.vat_photos || []"
                                    :photo-urls="form.vat_photo_urls || []" :add-file-url="route('backend.donhang.media.store',
                                        {
                                            item: form.id,
                                            collection: 'vat',
                                        })" :remove-file-url="route('backend.donhang.media.destroy',
                                            {
                                                item: form.id,
                                                collection: 'vat',
                                            }
                                        )" @uploaded="handleVatUploaded" @deleted="handleVatDeleted" />
                            </div>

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
                                :error="form.errors.dia_diem_den_id">
                                <GSelect id="dia_diem_den_id" v-model="form.dia_diem_den_id" :options="diaDiemIds" />
                            </GField>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3">
                            <GField :label="__('Đối tác')" for="doi_tac_id" :error="form.errors.doi_tac_id">
                                <GSelect id="doi_tac_id" :placeholder="__('Chọn đối tác')" :options="doiTacIds"
                                    v-model="form.doi_tac_id" />
                            </GField>
                            <GField :label="__('Dịch vụ')" for="dich_vu_id" :error="form.errors.dich_vu_id">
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

                        <!-- 4. HOA HỒNG VÀ THƯỞNG -->
                        <div style="margin-top: 10px;">
                            <div class="flex items-center gap-3">
                                <strong>Hoa hồng và thưởng</strong>

                                <button type="submit" class="button btn-donhang is-secondary"
                                    @click.prevent="tinhhoahong">
                                    Tính hoa hồng
                                </button>
                            </div>

                            <div class="grid md:grid-cols-6 gap-3 mt-2">
                                <GField :label="__('Hoa hồng (%)')">
                                    <span>{{ form.hoa_hong }}</span>
                                </GField>

                                <GField :label="__('Thưởng theo hoa hồng')">
                                    <span>{{ parseFloat(form.thuong_hoa_hong).toLocaleString('vi-VN') }}</span>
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

                                <GField :label="__('LN gộp (sau khi trừ HH)')">
                                    <span>{{ loinhuanTruHH.toLocaleString('vi-VN') }}</span>
                                </GField>

                                <GField :label="__('Tỷ suất lợi nhuận (%)')">
                                    <span>{{ tySuatLoiNhuan }}%</span>
                                </GField>
                            </div>
                        </div>

                        <!-- 6. THÔNG TIN PHÂN LOẠI ĐƠN HÀNG -->
                        <div style="margin-top: 10px;">
                            <strong>Thông tin phân loại đơn hàng</strong>

                            <div class="grid md:grid-cols-3 gap-3 mt-2">
                                <GSwitch :label="__('Đơn hàng giảm giá')"
                                    id="don_giam_gia" v-model="form.don_giam_gia" />

                                <GSwitch :label="__('Giám đốc/quản lý giới thiệu')"
                                    id="don_gioi_thieu" v-model="form.don_gioi_thieu" />

                                <GSwitch :label="__('Đơn hàng bị lỗ')"
                                    id="don_hang_loi" v-model="form.don_hang_loi" />
                            </div>
                        </div>

                        <LichSuDonHangEdit :don-hang="donHang" :tinh-trang="form.tinhTrangs"
                            :tinh-trang-ids="tinhTrangIds" ref="tableList">
                        </LichSuDonHangEdit>


                        <button type="submit" class="button btn-donhang is-primary " @click.prevent="submit">
                            {{ __('Lưu lại') }}</button>

                        <button v-if="form.draft" type="submit" class="button btn-donhang is-secondary ms-2"
                            @click.prevent="submitDonHang">
                            {{ __('Tạo đơn hàng') }}</button>

                        <button v-if="role === 'admin' && !form.draft" type="submit"
                            class="button ms-2 text-warning-500" style="border: 2px solid currentColor; color: #FFC107;"
                            @click.prevent="lockDonHang">
                            {{ __('Khóa đơn hàng') }}
                        </button>
                        <DeleteAction class="ml-1" :record="donHang" :label="resourceName"
                            :action-url="route(routes.delete, donHang.id)" :disabled="form.processing" />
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
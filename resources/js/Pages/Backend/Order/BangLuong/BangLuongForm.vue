<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    GForm,
    GField,
    GTextInput,
    GSelect2,
} from '@/Components/GForms/form';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import GTextarea from '@/Components/GForms/GTextarea.vue';

const props = defineProps([
    'bangLuong',
    'nhanVienIds',
    'breadcrumb',
    'pageTitle',
    'formTitle',
    'routes',
    'resourceName',
    'contacts',
    'role',
]);

const formMode = computed(() => props.bangLuong?.id > 0 ? 'edit' : 'create');

const form = useForm({
    ...props.bangLuong
});

const chucVu = computed(() => {
    const nhanVien = props.nhanVienIds.find(nv => nv.value === form.nhan_vien_id) || null;
    const chucVu = nhanVien?.chuc_vu;
    form.chuc_vu = chucVu;
    return chucVu;
});

const luongCanBan = computed(() => {
    if (form.muc_luong && form.ngay_cong_chuan && form.ngay_di_lam) {
        let mucLuong = parseFloat(form.muc_luong) || 0;
        let ngay = parseFloat(form.ngay_cong_chuan) || 0;
        let luong = Math.round(mucLuong / ngay * tongNgayTinhLuong.value);
        form.luong_can_ban = luong;
        return luong;
    }
    return 0;
})

function tinhdoanhthu() {
    let id = form.nhan_vien_id;
    let startDate = form.ngay_bat_dau;
    let endDate = form.ngay_ket_thuc;
    axios.get(route('backend.bangluong.tinhDoanhThu', { id, startDate, endDate }))
        .then((response) => {
            let cat = response.data;
            tongDon.value = cat.soDonTong;
            form.so_don_thuong = cat.soDonThuong;
            form.so_don_loi = cat.soLoi;
            form.so_don_giam = cat.soDonGiam;
            form.so_don_gioi_thieu = cat.soDonGT;
            form.doanh_thu = parseFloat(cat.doanhThuThuong);
            form.doanh_thu_don_giam_gia = parseFloat(cat.doanhThuGiam);
            form.doanh_thu_don_loi = parseFloat(cat.doanhThuLoi);
            form.doanh_thu_gioi_thieu = parseFloat(cat.doanhThuGT);
            form.thuong_don_thuong = parseFloat(cat.thuongDonThuong);
            form.thuong_don_giam_gia = parseFloat(cat.thuongDonGiam);
            form.thuong_gioi_thieu = parseFloat(cat.thuongGT);
            form.tien_thu_thieu = parseFloat(cat.tienThuThieu);
        });
}

const tongThuong = computed(() => {
    if (form.thuong_don_giam_gia || form.thuong_don_thuong || form.thuong_gioi_thieu) {
        let thuong = form.thuong_don_thuong || 0;
        let giam = form.thuong_don_giam_gia || 0;
        let gioiThieu = form.thuong_gioi_thieu || 0;
        let tongThuong = parseFloat(thuong + giam + gioiThieu);
        form.tong_thuong = tongThuong;
        return tongThuong;
    }
    return 0;
});

const tongThuongThucLanh = computed(() => {
    if (form.phan_tram_thuong) {
        let phanTram = form.phan_tram_thuong || 0;
        let tongThuongTL = parseFloat(tongThuong.value * phanTram / 100);
        form.tong_thuong = tongThuongTL;
        return tongThuongTL;
    }
    return tongThuong.value;
});
const tongDon = computed(() => {
    if (form.so_don_thuong || form.so_don_loi || form.so_don_giam || form.so_don_gioi_thieu) {
        let thuong = form.so_don_thuong || 0;
        let loi = form.so_don_loi || 0;
        let giam = form.so_don_giam || 0;
        let gioiThieu = form.so_don_gioi_thieu || 0;
        return parseFloat(thuong + loi + giam + gioiThieu);
    }
    return 0;
});
const tongDoanhThu = computed(() => {
    if (form.doanh_thu || form.doanh_thu_don_loi || form.doanh_thu_don_giam_gia || form.doanh_thu_gioi_thieu) {
        let thuong = form.doanh_thu || 0;
        let loi = form.doanh_thu_don_loi || 0;
        let giam = form.doanh_thu_don_giam_gia || 0;
        let gioiThieu = form.doanh_thu_gioi_thieu || 0;
        return parseFloat(thuong + loi + giam + gioiThieu);
    }
    return 0;
});

const tongNgayTinhLuong = computed(() => {
    let diLam = parseFloat(form.ngay_di_lam) || 0;
    let nghiPhep = parseFloat(form.ngay_nghi_phep) || 0;
    let khongTinhLuong = parseFloat(form.ngay_khong_tinh_luong) || 0;
    let tongNgay = parseFloat(diLam + nghiPhep - khongTinhLuong) || 0;
    form.tong_ngay_tinh_luong = tongNgay;
    return tongNgay;
})

const tongThuNhap = computed(() => {
    let tn = parseFloat(form.trach_nhiem) || 0;
    let cc = parseFloat(form.chuyen_can) || 0;
    let pcxx = parseFloat(form.phu_cap_xang_xe) || 0;
    let pcdt = parseFloat(form.phu_cap_dien_thoai) || 0;
    let pc = parseFloat(form.phu_cap) || 0;
    let tc = parseFloat(form.tang_ca) || 0;
    let tongThu = parseFloat(luongCanBan.value + tongThuongThucLanh.value + tn + cc + pcxx + pcdt + pc + tc);
    form.tong_thu_nhap = tongThu;
    return tongThu;
})

const BHYT = computed(() => {
    let luongCanBan = parseFloat(form.luong_can_ban) || 0;
    let bhyt = parseFloat(form.bhyt) || 0;
    return parseFloat(luongCanBan * bhyt / 100) || 0;
})
const BHXH = computed(() => {
    let luongCanBan = parseFloat(form.luong_can_ban) || 0;
    let bhxh = parseFloat(form.bhxh) || 0;
    return parseFloat(luongCanBan * bhxh / 100) || 0;
})
const BHTN = computed(() => {
    let luongCanBan = parseFloat(form.luong_can_ban) || 0;
    let bhtn = parseFloat(form.bhtn) || 0;
    return parseFloat(luongCanBan * bhtn / 100) || 0;
})

const tongKhauTru = computed(() => {
    let thueTNCN = parseFloat(form.thue_tncn) || 0;
    let tienThuThieu = parseFloat(form.tien_thu_thieu) || 0;
    let tongKhauTru = parseFloat(BHTN.value + BHXH.value + BHYT.value + thueTNCN + tienThuThieu);
    form.tong_khau_tru = tongKhauTru;
    return tongKhauTru;
})

const luongthuclanh = computed(() => {
    let tamUng = parseFloat(form.tam_ung) || 0;
    let luong = parseFloat(tongThuNhap.value - tongKhauTru.value - tamUng);
    form.luong_thuc_lanh = luong;
    return luong;
});

function printBL() {
    form.post(route('backend.bangluong.print_bang_luong'), {
        bangLuong: props.bangLuong,
    })
}

const submit = () => {
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.defaults(props.bangLuong)
                form.reset();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.defaults(props.bangLuong)
                form.reset();
            }
        });
    }
}
</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm>
            <div>
                <GCard>
                    <template #title>{{ formTitle }}</template>
                    <button class="button is-primary btn-print float-end mr-1" @click.prevent="printBL">
                        {{ __('In Bảng Lương') }}</button>
                    <div class="grid md:grid-cols-3 gap-3">
                        <GField :label="__('Tên bảng lương')" for="ten_bang_luong" :error="form.errors.ten_bang_luong"
                            required>
                            <GTextInput id="ten_bang_luong" v-model="form.ten_bang_luong" v-if="role === 'admin'" />
                            <span v-else>{{ form.ten_bang_luong }}</span>
                        </GField>
                        <GField :label="__('Tên nhân viên')" for="nhan_vien_id" :error="form.errors.nhan_vien_id"
                            required>
                            <span v-if="role === 'nhan-vien'">{{ form.nhan_vien_id }}</span>

                            <GSelect2 v-else id="nhan_vien_id" v-model="form.nhan_vien_id" :options="nhanVienIds" />
                        </GField>
                        <GField :label="__('Chức vụ')">
                            {{ chucVu }}
                        </GField>
                    </div>
                    <GField :label="__('Ghi chú')" for="ghi_chu" :error="form.errors.ghi_chu">
                        <GTextarea id="ghi_chu" v-model="form.ghi_chu" v-if="role === 'admin'" />
                        <span v-else>{{ form.ghi_chu }}</span>
                    </GField>

                    <div class="grid md:grid-cols-5 gap-3">
                        <GField :label="__('Ngày công chuẩn')" for="ngay_cong_chuan"
                            :error="form.errors.ngay_cong_chuan">
                            <GNumberInput id="ngay_cong_chuan" v-model="form.ngay_cong_chuan" v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_cong_chuan }}</span>
                        </GField>
                        <GField :label="__('Ngày đi làm')" for="ngay_di_lam" :error="form.errors.ngay_di_lam">
                            <GNumberInput id="ngay_di_lam" v-model="form.ngay_di_lam" v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_di_lam }}</span>
                        </GField>
                        <GField :label="__('Ngày nghỉ tính phép năm')" for="ngay_nghi_phep"
                            :error="form.errors.ngay_nghi_phep">
                            <GNumberInput id="ngay_nghi_phep" v-model="form.ngay_nghi_phep" v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_nghi_phep }}</span>
                        </GField>
                        <GField :label="__('Ngày nghỉ không lương')" for="ngay_khong_tinh_luong"
                            :error="form.errors.ngay_khong_tinh_luong">
                            <GNumberInput id="ngay_khong_tinh_luong" v-model="form.ngay_khong_tinh_luong"
                                v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_khong_tinh_luong }}</span>
                        </GField>
                        <GField :label="__('Tổng ngày tính lương')">
                            <span>{{ tongNgayTinhLuong.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>
                    <div class="mt-3 mb-4">
                        <strong style="font-size: 16px;">Tổng tiền lương</strong>
                    </div>

                    <div class="grid md:grid-cols-5 gap-3">
                        <GField :label="__('Mức lương')" for="muc_luong" :error="form.errors.muc_luong" required>
                            <GNumberInput id="muc_luong" v-model="form.muc_luong" v-if="role === 'admin'" />
                            <span v-else>{{ form.muc_luong }}</span>
                        </GField>
                        <GField :label="__('Phép năm còn lại')" for="phep_nam" :error="form.errors.phep_nam">
                            <GNumberInput id="phep_nam" v-model="form.phep_nam" v-if="role === 'admin'" />
                            <span v-else>{{ form.phep_nam }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-5 gap-3">
                        <GField :label="__('Lương căn bản')">
                            <span>{{ luongCanBan.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Trách nhiệm')" for="trach_nhiem" :error="form.errors.trach_nhiem">
                            <GNumberInput id="trach_nhiem" v-model="form.trach_nhiem" v-if="role === 'admin'" />
                            <span v-else>{{ form.trach_nhiem }}</span>
                        </GField>
                        <GField :label="__('Chuyên cần')" for="chuyen_can" :error="form.errors.chuyen_can">
                            <GNumberInput id="chuyen_can" v-model="form.chuyen_can" v-if="role === 'admin'" />
                            <span v-else>{{ form.chuyen_can }}</span>
                        </GField>

                        <GField :label="__('Phụ cấp xăng xe')" for="phu_cap_xang_xe"
                            :error="form.errors.phu_cap_xang_xe">
                            <GNumberInput id="phu_cap_xang_xe" v-model="form.phu_cap_xang_xe" v-if="role === 'admin'" />
                            <span v-else>{{ form.phu_cap_xang_xe }}</span>
                        </GField>
                        <GField :label="__('Phụ cấp điện thoại')" for="phu_cap_dien_thoai"
                            :error="form.errors.phu_cap_dien_thoai">
                            <GNumberInput id="phu_cap_dien_thoai" v-model="form.phu_cap_dien_thoai"
                                v-if="role === 'admin'" />
                            <span v-else>{{ form.phu_cap_dien_thoai }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-5 gap-3">
                        <GField :label="__('Tăng ca')" for="tang_ca" :error="form.errors.tang_ca">
                            <GNumberInput id="tang_ca" v-model="form.tang_ca" v-if="role === 'admin'" />
                            <span v-else>{{ form.tang_ca }}</span>
                        </GField>
                        <GField :label="__('Phụ cấp khác')" for="phu_cap" :error="form.errors.phu_cap">
                            <GNumberInput id="phu_cap" v-model="form.phu_cap" v-if="role === 'admin'" />
                            <span v-else>{{ form.phu_cap }}</span>
                        </GField>
                        <GField :label="__('Ngày bắt đầu tính doanh thu')" for="ngay_bat_dau"
                            :error="form.errors.ngay_bat_dau" required>
                            <GDatepicker id="ngay_bat_dau" v-model="form.ngay_bat_dau" :enable-time="true"
                                v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_bat_dau }}</span>
                        </GField>
                        <GField :label="__('Ngày kết thúc tính doanh thu')" for="ngay_ket_thuc"
                            :error="form.errors.ngay_ket_thuc" required>
                            <GDatepicker id="ngay_ket_thuc" v-model="form.ngay_ket_thuc" :enable-time="true"
                                v-if="role === 'admin'" />
                            <span v-else>{{ form.ngay_ket_thuc }}</span>
                        </GField>
                        <GField :label="__('Doanh thu nhân viên')" v-if="role === 'admin'">
                            <button class="button is-secondary mt-2" @click="tinhdoanhthu">Tính doanh thu của nhân
                                viên</button>
                        </GField>
                    </div>
                    <div class="mt-3">
                        <strong style="font-size: 16px;">Hoa Hồng</strong>
                    </div>

                    <div class="grid md:grid-cols-4 gap-3 mt-4">
                        <GField :label="__('Tổng số đơn thường')">
                            <span>{{ form.so_don_thuong }}</span>
                        </GField>
                        <GField :label="__('Doanh thu tổng')">
                            <span>{{ form.doanh_thu.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tiền thưởng')">
                            <span>{{ form.thuong_don_thuong.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Phần trăm hoa hồng (%)')">
                            <GNumberInput id="phan_tram_thuong" v-model="form.phan_tram_thuong" v-if="role === 'admin'" />
                            <span v-else>{{ form.phan_tram_thuong }}</span>
                        </GField>
                    </div>
                    <div class="grid md:grid-cols-4 gap-3 mt-4">
                        <GField :label="__('Tổng số đơn giảm giá')">
                            <span>{{ form.so_don_giam }}</span>
                        </GField>
                        <GField :label="__('Doanh thu giảm giá')">
                            <span>{{ form.doanh_thu_don_giam_gia.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tiền thưởng')">
                            <span>{{ form.thuong_don_giam_gia.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tổng tiền thưởng thực lãnh')">
                            <span>{{ tongThuongThucLanh.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-4 gap-3 mt-4">
                        <GField :label="__('Tổng số đơn lỗ')">
                            <span>{{ form.so_don_loi }}</span>
                        </GField>
                        <GField :label="__('Doanh thu đơn lỗ')">
                            <span>{{ form.doanh_thu_don_loi.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tiền thưởng')">
                            <span>{{ 0 }}</span>
                        </GField>
                        <GField :label="__('TỔNG THU NHẬP')">
                            <span>{{ tongThuNhap.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-4 gap-3 mt-4">
                        <GField :label="__('Tổng số đơn GĐ/QL giới thiệu')">
                            <span>{{ form.so_don_gioi_thieu }}</span>
                        </GField>
                        <GField :label="__('Doanh thu đơn GĐ/QL giới thiệu')">
                            <span>{{ form.doanh_thu_gioi_thieu.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tiền thưởng')">
                            <span>{{ form.thuong_gioi_thieu.toLocaleString('vi-VN') }}</span>
                        </GField>

                    </div>
                    <div class="grid md:grid-cols-4 gap-3 mt-4">
                        <GField :label="__('Tổng số đơn')">
                            <span>{{ tongDon }}</span>
                        </GField>
                        <GField :label="__('Tổng doanh thu')">
                            <span>{{ tongDoanhThu.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Tổng tiền thưởng ban đầu')">
                            <span>{{ tongThuong.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>

                    <div class="mt-3">
                        <strong style="font-size: 16px;">Các khấu trừ vào khoản lương</strong>
                    </div>

                    <div class="grid md:grid-cols-4 gap-3">
                        <GField :label="__('BHXH (%)')" for="bhxh" :error="form.errors.bhxh">
                            <GNumberInput id="bhxh" v-model="form.bhxh" v-if="role === 'admin'" />
                            <span v-else>{{ form.bhxh }}</span>
                        </GField>
                        <GField :label="__('BHYT (%)')" for="bhyt" :error="form.errors.bhyt">
                            <GNumberInput id="bhyt" v-model="form.bhyt" v-if="role === 'admin'" />
                            <span v-else>{{ form.bhyt }}</span>
                        </GField>
                        <GField :label="__('BHTN (%)')" for="bhtn" :error="form.errors.bhtn">
                            <GNumberInput id="bhtn" v-model="form.bhtn" v-if="role === 'admin'" />
                            <span v-else>{{ form.bhtn }}</span>
                        </GField>

                    </div>

                    <div class="grid md:grid-cols-4 gap-3">
                        <GField :label="__('BHXH')" for="bhxh" :error="form.errors.bhxh">
                            <span>{{ BHXH.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('BHYT')" for="bhyt" :error="form.errors.bhyt">
                            <span>{{ BHYT.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('BHTN')" for="bhtn" :error="form.errors.bhtn">
                            <span>{{ BHTN.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('TỔNG KHẤU TRỪ')">
                            <span>{{ tongKhauTru.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-4 gap-3">
                        <GField :label="__('Thuế TNCN')" for="thue_tncn" :error="form.errors.thue_tncn">
                            <GNumberInput id="thue_tncn" v-model="form.thue_tncn" v-if="role === 'admin'" />
                            <span v-else>{{ form.thue_tncn }}</span>
                        </GField>
                        <GField :label="__('Tiền phạt thu thiếu ')" for="tien_thu_thieu"
                            :error="form.errors.tien_thu_thieu">
                            <span>{{ form.tien_thu_thieu.toLocaleString('vi-VN') }}</span>
                        </GField>

                    </div>
                    <div class="grid md:grid-cols-4 gap-3">
                        <GField :label="__('Tạm ứng')" for="tam_ung" :error="form.errors.tam_ung">
                            <GNumberInput id="tam_ung" v-model="form.tam_ung" v-if="role === 'admin'" />
                            <span v-else>{{ form.tam_ung }}</span>
                        </GField>
                        <GField :label="__('LƯƠNG THỰC LÃNH')" for="luong_thuc_lanh"
                            :error="form.errors.luong_thuc_lanh" class="mt-4 text-lg col-end-6 col-span-2">
                            <span>{{ luongthuclanh.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>
                </GCard>
                <div class="space-x-2 mt-4" v-if="role === 'admin'">
                    <button type="submit" :disabled="form.processing" class="button is-primary" @click="submit">{{
                        __('Lưu lại')
                    }}</button>
                    <DeleteAction v-if="formMode === 'edit'" class="ml-1 is-plain" :confirm-title="resourceName"
                        :action-url="route(routes.delete, bangLuong.id)" :disabled="form.processing" />
                </div>
            </div>
        </GForm>
    </AppLayout>
</template>
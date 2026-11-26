<script setup>
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import GOffcanvas from '@/Components/GOffcanvas.vue';
import GDivider from '@/Components/GDivider.vue';
import { GDatepicker, GSelect, GTextInput } from '@/Components/GForms/form';
import GSwitch from '@/Components/GForms/GSwitch.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import FileGallery from './Partials/FileGallery.vue';

const props = defineProps({
    item: Object,
    open: Boolean,
    doiTac: Array,
    tinhTrangDon: Array,
    role: String,
});

const emit = defineEmits(["close", 'saved']);

const mode = ref('view');
const senderGallery = ref(null);
const documentGallery = ref(null);
const vatGallery = ref(null);

const formData = computed(() => {
    return {
        id: props.item?.id,
        ngay_tao: props.item?.ngay_tao,
        ten_mat_hang: props.item?.ten_mat_hang,
        thoi_gian_giao_du_kien: props.item?.thoi_gian_giao_du_kien,
        ghi_chu: props.item?.ghi_chu,
        chargeable_weight: props.item?.chargeable_weight,
        gross_weight: props.item?.gross_weight,
        so_van_don_noi_bo: props.item?.so_van_don_noi_bo,
        so_van_don_chuyen_tiep: props.item?.so_van_don_chuyen_tiep,
        ma_noi_dia: props.item?.ma_noi_dia,
        doi_tac_id: props.item?.doi_tac_id,
        cuoc_ban: props.item?.cuoc_ban,
        phu_thu: props.item?.phu_thu || 0,
        giam_gia: props.item?.giam_gia || 0,
        cuoc_ban_le: props.item?.cuoc_ban_le || 0,
        don_gia: props.item?.don_gia || 0,
        vat: props.item?.vat || 0,
        loi_nhuan_gop_tong: props.item?.loi_nhuan_gop_tong || 0,
        cuoc_lalamove: props.item?.cuoc_lalamove,
        cuoc_dai_ly: props.item?.cuoc_dai_ly,
        da_nhan_hang: props.item?.da_nhan_hang,
        da_thanh_toan: props.item?.da_thanh_toan,
        can_xuat_don: props.item?.can_xuat_don,
        da_thanh_toan_dai_ly: props.item?.da_thanh_toan_dai_ly,
        lichSuTinhTrang: props.item?.tinhTrangs,
        tinhTrangs: {
            thoi_gian_van_chuyen: null,
            tinh_trang_id: null,
        },
        nguoi_nhan_id: props.item?.nguoi_nhan_id,
        nguoi_gui_id: props.item?.nguoi_gui_id,
        nguoi_ban_hang_id: props.item?.nguoi_ban_hang_id,
        dich_vu_id: props.item?.dich_vu_id,
        dia_diem_den_id: props.item?.dia_diem_den_id,
        sender_photos: props.item?.sender_photos,
        document_photos: props.item?.document_photos,
        vat_photos: props.item?.vat_photos,
        sender_photo_urls: props.item?.sender_photo_urls,
        document_photo_urls: props.item?.document_photo_urls,
        vat_photo_urls: props.item?.vat_photo_urls,
    }
});

const form = useForm(formData.value);

function close() {
    emit('close');
}

function submit() {
    form.put(route('backend.donhang.quick_update', { item: form.id }, {
        ...form
    }), {
        onSuccess: () => {
            emit('close');
            form.defaults(props.item);
            form.reset();
        }
    });
}

const cuocBan = computed(() => {
    if (form.don_gia && form.chargeable_weight) {
        let DIM = parseFloat(form.chargeable_weight) || 0;
        let gia = parseFloat(form.don_gia) || 0;
        form.cuoc_ban = parseFloat(DIM * gia);
        return parseFloat(DIM * gia);
    }
    return form.cuoc_ban;
})

const tongcuocbanVAT = computed(() => {
    if (cuocBan.value || form.cuoc_dai_ly || form.phu_thu || form.cuoc_ban_le ) {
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

const loinhuan = computed(() => {
    if ((cuocBan.value || form.phu_thu || form.cuoc_lalamove || form.cuoc_ban_le) && form.cuoc_dai_ly > 0) {
        let cuocDL = parseFloat(form.cuoc_dai_ly || 0);
        let cuocGrab = parseFloat(form.cuoc_lalamove || 0);
        let loiNhuan = parseFloat(tongcuocbanVAT.value - cuocDL - cuocGrab);
        form.loi_nhuan_gop_tong = loiNhuan;
        return loiNhuan;
    }
    return 0;
});

watch(formData, (val) => {
    form.defaults(val);
    form.reset();
    mode.value = 'view';
});
</script>

<template>
    <GOffcanvas ref="offcanvas" :open="open" @close="close" size="lg">
        <template #header v-if="item">
            <h3 class="offcanvas-header">{{ form.so_van_don_noi_bo }}</h3>
            <GDivider padding="py-6" />
        </template>
        <template #content v-if="item">
            <section class="preview-section">
                <h4>
                    <span>{{ __('Thông tin đơn hàng') }} #{{ item.id }}</span>
                </h4>
                <GForm @submit="submit">
                    <GField :label="__('Thời gian giao hàng dự kiến')">
                        <GTextInput v-model="form.thoi_gian_giao_du_kien" />
                    </GField>
                    <GField :label="__('Tên mặt hàng')" :error="form.errors.ten_mat_hang" required>
                        <GTextInput id="ten_mat_hang" v-model="form.ten_mat_hang" />
                    </GField>
                    <GField :label="__('Ghi chú')" :error="form.errors.ghi_chu">
                        <GTextInput id="ghi_chu" v-model="form.ghi_chu" />
                    </GField>
                    <GField :label="__('Mã đơn chuyển tiếp')" :error="form.errors.so_van_don_chuyen_tiep">
                        <GTextInput id="so_van_don_chuyen_tiep" v-model="form.so_van_don_chuyen_tiep" />
                    </GField>
                    <GField :label="__('Mã giao hàng nội địa')" :error="form.errors.ma_noi_dia">
                        <GTextInput id="ma_noi_dia" v-model="form.ma_noi_dia" readonly />
                    </GField>
                    <GField :label="__('Đối tác')" for="doi_tac_id" :error="form.errors.doi_tac_id">
                        <GSelect id="doi_tac_id" v-model="form.doi_tac_id" :options="doiTac" />
                    </GField>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Chargeable Weight')" for="chargeable_weight"
                            :error="form.errors.chargeable_weight">
                            <GNumberInput id="chargeable_weight" v-model="form.chargeable_weight" />
                        </GField>
                        <GField :label="__('Đơn giá')" for="don_gia" :error="form.errors.don_gia">
                            <GNumberInput id="don_gia" v-model="form.don_gia" />
                        </GField>

                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Cước bán')" for="cuoc_ban" :error="form.errors.cuoc_ban">
                            <span>{{ cuocBan.toLocaleString('vi-VN') }}</span>
                        </GField>
                        <GField :label="__('Cước bán lẻ')" for="cuoc_ban_le" :error="form.errors.cuoc_ban_le">
                            <GNumberInput id="cuoc_ban_le" v-model="form.cuoc_ban_le" />
                        </GField>
                        <GField :label="__('Phụ Thu')" for="phu_thu" :error="form.errors.phu_thu">
                            <GNumberInput id="phu_thu" v-model="form.phu_thu" />
                        </GField>
                        <GField :label="__('Giảm giá')" for="giam_gia" :error="form.errors.giam_gia">
                            <GNumberInput id="giam_gia" v-model="form.giam_gia" />
                        </GField>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Cước lalamove')" for="cuoc_lalamove" :error="form.errors.cuoc_lalamove">
                            <GNumberInput id="cuoc_lalamove" v-model="form.cuoc_lalamove" />
                        </GField>
                        <GField :label="__('Cước đại lý')" for="cuoc_dai_ly" :error="form.errors.cuoc_dai_ly"
                            v-if="role === 'admin'">
                            <GNumberInput id="cuoc_dai_ly" v-model="form.cuoc_dai_ly" />
                        </GField>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Tổng cước bán (tính VAT nếu có)')">
                                <span>{{ tongcuocbanVAT.toLocaleString('vi-VN') }}</span>
                            </GField>

                        <GField :label="__('Lợi nhuận gộp')" for="loi_nhuan" :error="form.errors.loi_nhuan"
                            v-if="role === 'admin'">
                            <span>{{ loinhuan.toLocaleString('vi-VN') }}</span>
                        </GField>
                    </div>

                    <div class="grid md:grid-cols-2 gap-3">
                        <div class="inline-flex items-center gap-3">
                            <GField :label="__('Đã TT đại lý')" for="da_thanh_toan_dai_ly"
                            :error="form.errors.da_thanh_toan_dai_ly">
                                <GSwitch id="da_thanh_toan_dai_ly" v-model="form.da_thanh_toan_dai_ly" />
                            </GField>
                            <button type="button" class="btn btn-sm px-2 py-1 fw-medium text-white border-0"
                                style="background-color: #EE5C1E; border-radius: 10px;"
                                @click="documentGallery?.open()">
                                <i :class="form.document_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
                            </button>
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
                        </div>
                        <div class="inline-flex items-center gap-3">
                            <GField :label="__('Khách đã TT')" for="da_thanh_toan" :error="form.errors.da_thanh_toan">
                                <GSwitch id="da_thanh_toan" v-model="form.da_thanh_toan" />
                            </GField>
                            <button type="button" class="btn btn-sm px-2 py-1 fw-medium text-white border-0"
                            style="background-color: #EE5C1E; border-radius: 10px;" @click="senderGallery?.open()">
                                <i :class="form.sender_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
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
                        </div>

                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Khách đã nhận')" for="da_nhan_hang" :error="form.errors.da_nhan_hang">
                            <GSwitch id="da_nhan_hang" v-model="form.da_nhan_hang" />
                        </GField>
                        <div class="inline-flex items-center gap-3">
                            <GField :label="__('Yêu cầu xuất hóa đơn')" for="can_xuat_don"
                            :error="form.errors.can_xuat_don">
                                <GSwitch id="can_xuat_don" v-model="form.can_xuat_don" />
                            </GField>
                            <button v-if="form.can_xuat_don" type="button"
                                    class="btn btn-sm px-2 py-1 my-2 fw-medium text-white border-0"
                                    style="background-color: #EE5C1E; border-radius: 10px;" @click="vatGallery?.open()">
                                    <i :class="form.vat_photos?.length ? 'bi bi-eye' : 'bi bi-plus-lg'"></i>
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
                    <strong>Thêm lịch sử đơn hàng</strong>
                    <div v-for="(item) in form.lichSuTinhTrang" :key="item.id">
                        <div class="grid md:grid-cols-2 gap-3">
                            <GField :label="__('Thời gian vận chuyển')">
                                <span>{{ item.thoi_gian_van_chuyen }}</span>
                            </GField>
                            <GField :label="__('Tình trạng')">
                                <span>{{ item.ten }}</span>
                            </GField>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <GField :label="__('Thời gian vận chuyển')">
                            <GDatepicker v-model="form.tinhTrangs.thoi_gian_van_chuyen" :enable-time="true" />
                        </GField>
                        <GField :label="__('Tình trạng')">
                            <GSelect v-model="form.tinhTrangs.tinh_trang_id" :options="tinhTrangDon" />
                        </GField>
                    </div>
                    <div class="space-x-2">
                        <button type="submit" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại')
                            }}</button>
                        <button class="button" :disabled="form.processing" @click.prevent="close">{{ __('Huỷ')
                            }}</button>
                    </div>
                </GForm>
            </section>

        </template>
    </GOffcanvas>
</template>

<style>
.preview-section {
    padding-left: 24px;
    padding-right: 24px;
}

.preview-section h4 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 0.5rem;
    color: #334155;
}

.preview-section .info {
    margin-bottom: 16px;
}

.preview-section .info:last-child {
    margin-bottom: 0;
}
</style>
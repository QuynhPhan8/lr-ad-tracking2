<script setup>
import PhotoPreview from '@/Pages/Backend/Order/DonHang/Partials/PhotoPreview.vue';
import { computed } from 'vue';
import { usePermission } from './usePermission';

const props = defineProps({
    column: Object,
    row: Object,
    highlightNegativeNumber: Boolean,
    type: {
        type: String,
        default: 'normal', // 'normal', 'checkbox', 'toggler', 'actions'
    },
    hasPhotos: {
        type: Boolean,
        default: false,
    },
});

const { hasRole } = usePermission();
const emit = defineEmits(['toggle-detail']);

const classes = computed(() => {
    const { type, column, row, highlightNegativeNumber } = props;

    let classes = '';

    if (type == 'toggler') {
        return classes;
    }

    if (type == 'actions') {
        classes += ' is-actions';
        return classes;
    }

    if (column.class) {
        classes += column.class;
    }

    if (column.sticky) {
        classes += ' sticky-col';
    }

    if (column.nowrap) {
        classes += ' whitespace-nowrap';
    }

    switch (column.align) {
        case 'left':
            classes += ' text-left';
            break;
        case 'center':
            classes += ' text-center';
            break;
        case 'right':
            classes += ' text-right';
            break;
        default:
            if (column.type == 'number') {
                classes += ' text-right';
            } else if (column.type == 'boolean') {
                classes += ' text-left';
            }
            break;
    }

    if (column.type == 'number' && highlightNegativeNumber && row[column.name] < 0) {
        classes += ' text-danger-500';
    }

    return classes;
});

const toggleDetail = (e) => {
    emit('toggle-detail', e);
}

</script>

<template>
    <td v-if="type == 'normal'" :data-label="column.label" :class="classes" :style="{ width: column?.width }"
        :rowspan="column.rowspan" :colspan="column.colspan">
        <div v-if="column.display" v-html="column.display(row)"></div>
        <slot v-else>
            <span v-if="column.type == 'number'">
                {{ row[column.name] ? numberHelper.formatNumber(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'date'">
                {{ row[column.name] ? dateHelper.formatDate(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'datetime'">
                {{ row[column.name] ? dateHelper.formatDateTime(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'boolean' && row[column.name]" :class="{ 'hidden': row['id'] === '' }"
                class="inline-flex items-center text-left">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    class="inline text-success-500">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm-.997-4L6.76 11.757l1.414-1.414 2.829 2.829 5.656-5.657 1.415 1.414L11.003 16z" />
                </svg>
                <PhotoPreview v-if=" !hasRole('dai-ly') &&
                    (
                        (column.name === 'khach_da_thanh_toan' && row.has_sender_photos) ||
                        (column.name === 'da_thanh_toan_dai_ly' && row.has_document_photos) ||
                        (column.name === 'can_xuat_don' && row.has_vat_photos)
                    )"
                    :photo-count="column.name === 'khach_da_thanh_toan'? row.sender_photo_count
                    : column.name === 'da_thanh_toan_dai_ly' ? row.document_photo_count
                    : row.vat_photo_count" :photo-urls="column.name === 'khach_da_thanh_toan'
                                    ? row.sender_photo_urls
                                    : column.name === 'da_thanh_toan_dai_ly'
                                        ? row.document_photo_urls
                                        : row.vat_photo_urls" :title="column.name === 'khach_da_thanh_toan'
                                    ? 'Ảnh người gửi'
                                    : column.name === 'da_thanh_toan_dai_ly'
                                        ? 'Ảnh chứng từ'
                                        : 'Ảnh VAT'" class="inline ml-1" />
            </span>
            <!-- note: :class="{ 'hidden': row['id'] === '' }": để ẩn dòng cuối của row trong đơn hàng -->
            <span v-else-if="column.type == 'boolean' && !row[column.name]" :class="{ 'hidden': row['id'] === '' }"
                class="inline-flex items-center text-left">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    class="inline text-danger-500">
                    <path fill="currentColor"
                        d="M9.172 16.242 12 13.414l2.828 2.828 1.414-1.414L13.414 12l2.828-2.828-1.414-1.414L12 10.586 9.172 7.758 7.758 9.172 10.586 12l-2.828 2.828z">
                    </path>
                    <path fill="currentColor"
                        d="M12 22c5.514 0 10-4.486 10-10S17.514 2 12 2 2 6.486 2 12s4.486 10 10 10zm0-18c4.411 0 8 3.589 8 8s-3.589 8-8 8-8-3.589-8-8 3.589-8 8-8z">
                    </path>
                </svg>
                <PhotoPreview v-if="
                    !hasRole('dai-ly') &&
                    (
                        (column.name === 'khach_da_thanh_toan' && row.has_sender_photos) ||
                        (column.name === 'da_thanh_toan_dai_ly' && row.has_document_photos) ||
                        (column.name === 'can_xuat_don' && row.has_vat_photos)
                    )
                "
                    :photo-count="column.name === 'khach_da_thanh_toan' ? row.sender_photo_count
                            : column.name === 'da_thanh_toan_dai_ly'
                                ? row.document_photo_count
                                : row.vat_photo_count" :photo-urls="column.name === 'khach_da_thanh_toan'
                                    ? row.sender_photo_urls
                                    : column.name === 'da_thanh_toan_dai_ly'
                                        ? row.document_photo_urls
                                        : row.vat_photo_urls" :title="column.name === 'khach_da_thanh_toan'
                                    ? 'Ảnh người gửi'
                                    : column.name === 'da_thanh_toan_dai_ly'
                                        ? 'Ảnh chứng từ'
                                        : 'Ảnh VAT'" class="inline ml-1" />
            </span>
            <span v-else v-html="row[column.name] != null ? row[column.name] : ''"></span>
        </slot>
    </td>
    <td v-if="type == 'actions'" :class="classes">
        <slot></slot>
    </td>
    <td v-if="type == 'toggler'" :class="classes">
        <span class="cursor-pointer detail-toggle transition" @click="toggleDetail">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="transition text-green-700"
                fill="currentColor">
                <path
                    d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z">
                </path>
                <path d="M9.293 7.707 13.586 12l-4.293 4.293 1.414 1.414L16.414 12l-5.707-5.707z"></path>
            </svg>
        </span>
    </td>
</template>
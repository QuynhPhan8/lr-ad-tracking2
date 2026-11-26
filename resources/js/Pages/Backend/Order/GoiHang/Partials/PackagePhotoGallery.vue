<script setup>
import {
    computed,
    onBeforeUnmount,
    ref,
    useTemplateRef,
    watch,
} from 'vue';

import GModalDialog from '@/Components/GModalDialog.vue';
import { useLightbox } from '@/Composables/useLightbox';

import 'glightbox/dist/css/glightbox.css';

/*
|--------------------------------------------------------------------------
| Props
|--------------------------------------------------------------------------
*/

const props = defineProps({
    packageId: {
        type: [Number, String],
        default: null,
    },

    // Storage paths của ảnh/file đã lưu
    photos: {
        type: Array,
        default: () => [],
    },

    // Public URLs tương ứng với photos
    photoUrls: {
        type: Array,
        default: () => [],
    },

    // File mới chọn, chưa upload
    pendingPhotos: {
        type: Array,
        default: () => [],
    },

    // Storage paths được đánh dấu xóa
    removedPhotos: {
        type: Array,
        default: () => [],
    },

    // Chỉ cho phép thêm/xóa khi đang sửa gói hàng
    editable: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits([
    'update:photos',
    'update:pendingPhotos',
    'update:removedPhotos',
]);

/*
|--------------------------------------------------------------------------
| Modal & refs
|--------------------------------------------------------------------------
*/

const showGallery = ref(false);
const fileInput = useTemplateRef('fileInput');
const gallery = useTemplateRef('gallery');

const open = () => {
    showGallery.value = true;
};

const close = () => {
    showGallery.value = false;
};

const openFilePicker = () => {
    if (!props.editable) return;
    fileInput.value?.click();
};

/*
|--------------------------------------------------------------------------
| Gallery ID & Lightbox
|--------------------------------------------------------------------------
*/

const galleryId = `package-gallery-${Math.random()
    .toString(36)
    .substring(2, 10)}`;

useLightbox({
    selector: `#${galleryId} .glightbox`,
    observe: true,
    observeTarget: gallery,
});

/*
|--------------------------------------------------------------------------
| Saved files
|--------------------------------------------------------------------------
*/

const savedFiles = computed(() => {
    const removed = new Set(props.removedPhotos || []);

    return (props.photos || []).map((path, index) => {
        const url = props.photoUrls?.[index] || '';
        const name = path ? path.split('/').pop() : '';
        const extension = name?.split('.').pop()?.toLowerCase() || '';

        return {
            path,
            url,
            name,
            file_type: extension === 'pdf' ? 'pdf' : 'image',
            removed: removed.has(path),
        };
    });
});

const visibleSavedFiles = computed(() =>
    savedFiles.value.filter(file => !file.removed)
);

const removedFiles = computed(() =>
    savedFiles.value.filter(file => file.removed)
);

/*
|--------------------------------------------------------------------------
| Pending previews
|--------------------------------------------------------------------------
*/

const pendingItems = ref([]);
let nextKey = 0;

function createPendingItem(file) {
    return {
        key: ++nextKey,
        file,
        name: file.name,
        file_type: file.type === 'application/pdf' ? 'pdf' : 'image',
        url: URL.createObjectURL(file),
    };
}

function revokePreview(item) {
    if (item?.url?.startsWith('blob:')) {
        URL.revokeObjectURL(item.url);
    }
}

function syncPendingItems(files = []) {
    const validFiles = (files || []).filter(
        file => typeof File !== 'undefined' && file instanceof File
    );

    const currentFiles = new Set(validFiles);

    pendingItems.value = pendingItems.value.filter(item => {
        if (currentFiles.has(item.file)) return true;

        revokePreview(item);
        return false;
    });

    const existingFiles = new Set(
        pendingItems.value.map(item => item.file)
    );

    validFiles.forEach(file => {
        if (!existingFiles.has(file)) {
            pendingItems.value.push(createPendingItem(file));
        }
    });
}

watch(
    () => props.pendingPhotos,
    files => syncPendingItems(files || []),
    { immediate: true, deep: true }
);

const totalPhotos = computed(
    () => visibleSavedFiles.value.length + pendingItems.value.length
);

/*
|--------------------------------------------------------------------------
| Add files
|--------------------------------------------------------------------------
*/

function selectFiles(event) {
    if (!props.editable) return;

    const selected = Array.from(event.target.files || []);

    const additions = selected.filter(file =>
        file.type.startsWith('image/') ||
        file.type === 'application/pdf'
    );

    if (additions.length) {
        const current = [...(props.pendingPhotos || [])];
        const merged = [...current];

        additions.forEach(file => {
            if (!merged.includes(file)) {
                merged.push(file);
            }
        });

        syncPendingItems(merged);
        emit('update:pendingPhotos', merged);
    }

    // Cho phép chọn lại cùng một file
    event.target.value = '';
}

/*
|--------------------------------------------------------------------------
| Remove / restore saved files
|--------------------------------------------------------------------------
*/

function removeSavedFile(file) {
    if (!props.editable) return;

    if ((props.removedPhotos || []).includes(file.path)) return;

    emit('update:removedPhotos', [
        ...(props.removedPhotos || []),
        file.path,
    ]);
}

function restoreSavedFile(file) {
    if (!props.editable) return;

    emit(
        'update:removedPhotos',
        (props.removedPhotos || []).filter(path => path !== file.path)
    );
}

/*
|--------------------------------------------------------------------------
| Remove pending files
|--------------------------------------------------------------------------
*/

function removePendingFile(item) {
    if (!props.editable) return;

    const remaining = (props.pendingPhotos || []).filter(
        file => file !== item.file
    );

    revokePreview(item);

    pendingItems.value = pendingItems.value.filter(
        current => current.key !== item.key
    );

    emit('update:pendingPhotos', remaining);
}

/*
|--------------------------------------------------------------------------
| Open PDF
|--------------------------------------------------------------------------
*/

function openFile(file) {
    if (!file?.url) return;

    window.open(file.url, '_blank', 'noopener,noreferrer');
}

/*
|--------------------------------------------------------------------------
| Expose
|--------------------------------------------------------------------------
*/

defineExpose({
    open,
    close,
    openFilePicker,
});

/*
|--------------------------------------------------------------------------
| Cleanup
|--------------------------------------------------------------------------
*/

onBeforeUnmount(() => {
    pendingItems.value.forEach(revokePreview);
});
</script>

<template>
    <div class="package-photo-gallery">
        <!-- Nút mở thư viện luôn hiển thị, kể cả chế độ xem -->
        <button
            type="button"
            class="package-photo-gallery__trigger"
            :title="totalPhotos ? 'Xem ảnh/file gói hàng' : 'Ảnh/file gói hàng'"
            @click="open"
        >
            <i :class="totalPhotos ? 'bi bi-eye' : 'bi bi-images'"></i>

            <span v-if="totalPhotos" class="package-photo-gallery__count">
                {{ totalPhotos }}
            </span>
        </button>

        <GModalDialog
            max-width="xl"
            :show="showGallery"
            @close="close"
        >
            <template #title>
                Ảnh / File gói hàng
            </template>

            <template #content>
                <div
                    :id="galleryId"
                    ref="gallery"
                    class="package-photo-gallery__content"
                >
                    <div class="package-photo-gallery__grid">
                        <!-- Add file: chỉ hiện khi được phép sửa -->
                        <button
                            v-if="editable"
                            type="button"
                            class="package-photo-gallery__add"
                            @click="openFilePicker"
                        >
                            <i class="bi bi-plus-lg"></i>
                            <span>Thêm file</span>
                        </button>

                        <!-- Files đã lưu -->
                        <div
                            v-for="file in visibleSavedFiles"
                            :key="`saved-${file.path}`"
                            class="package-photo-gallery__item"
                        >
                            <!-- Ảnh: mở GLightbox -->
                            <a
                                v-if="file.file_type === 'image' && file.url"
                                :href="file.url"
                                :data-title="file.name"
                                :data-gallery="galleryId"
                                class="glightbox package-photo-gallery__link"
                            >
                                <div class="package-photo-gallery__preview">
                                    <img
                                        :src="file.url"
                                        :alt="file.name"
                                        class="package-photo-gallery__image"
                                    />
                                </div>
                            </a>

                            <!-- PDF hoặc file chưa có URL -->
                            <button
                                v-else
                                type="button"
                                class="package-photo-gallery__file"
                                :disabled="!file.url"
                                @click="openFile(file)"
                            >
                                <i
                                    :class="file.file_type === 'pdf'
                                        ? 'bi bi-file-earmark-pdf'
                                        : 'bi bi-file-earmark'"
                                ></i>
                                <span>
                                    {{ file.file_type === 'pdf' ? 'Xem PDF' : 'Chưa có URL' }}
                                </span>
                            </button>

                            <div
                                class="package-photo-gallery__name"
                                :title="file.name"
                            >
                                {{ file.name }}
                            </div>

                            <button
                                v-if="editable"
                                type="button"
                                class="package-photo-gallery__delete"
                                title="Đánh dấu xóa"
                                @click="removeSavedFile(file)"
                            >
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        <!-- File mới chọn: chưa upload -->
                        <div
                            v-for="item in pendingItems"
                            :key="`pending-${item.key}`"
                            class="package-photo-gallery__item"
                        >
                            <!-- Ảnh mới: cũng mở GLightbox -->
                            <a
                                v-if="item.file.type.startsWith('image/')"
                                :href="item.url"
                                :data-title="item.name"
                                :data-gallery="galleryId"
                                class="glightbox package-photo-gallery__link"
                            >
                                <div class="package-photo-gallery__preview">
                                    <img
                                        :src="item.url"
                                        :alt="item.name"
                                        class="package-photo-gallery__image"
                                    />
                                </div>
                            </a>

                            <!-- PDF mới: mở tab mới -->
                            <button
                                v-else
                                type="button"
                                class="package-photo-gallery__file"
                                @click="openFile(item)"
                            >
                                <i class="bi bi-file-earmark-pdf"></i>
                                <span>Xem PDF</span>
                            </button>

                            <div
                                class="package-photo-gallery__name"
                                :title="item.name"
                            >
                                {{ item.name }}
                                <span class="package-photo-gallery__pending-label">
                                    Chưa lưu
                                </span>
                            </div>

                            <button
                                v-if="editable"
                                type="button"
                                class="package-photo-gallery__delete"
                                title="Bỏ file mới"
                                @click="removePendingFile(item)"
                            >
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Các file đã đánh dấu xóa, có thể hoàn tác -->
                    <div
                        v-if="editable && removedFiles.length"
                        class="package-photo-gallery__removed"
                    >
                        <div class="package-photo-gallery__removed-title">
                            File đã đánh dấu xóa
                        </div>

                        <div
                            v-for="file in removedFiles"
                            :key="`removed-${file.path}`"
                            class="package-photo-gallery__removed-item"
                        >
                            <span :title="file.name">
                                {{ file.name }}
                            </span>

                            <button
                                type="button"
                                @click="restoreSavedFile(file)"
                            >
                                Hoàn tác
                            </button>
                        </div>
                    </div>

                    <!-- Trạng thái rỗng -->
                    <div
                        v-if="!totalPhotos && !editable"
                        class="package-photo-gallery__empty"
                    >
                        <i class="bi bi-folder2-open"></i>
                        <span>Chưa có ảnh/file</span>
                    </div>

                    <input
                        ref="fileInput"
                        type="file"
                        class="hidden"
                        multiple
                        accept="image/*,.pdf,application/pdf"
                        @change="selectFiles"
                    />
                </div>
            </template>

            <template #footer>
                <button
                    type="button"
                    class="button"
                    @click="close"
                >
                    Đóng
                </button>
            </template>
        </GModalDialog>
    </div>
</template>

<style scoped>
.package-photo-gallery__trigger {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    min-width: 34px;
    min-height: 34px;
    padding: 0.35rem 0.5rem;
    border: 1px solid #ee5c1e;
    border-radius: 0.375rem;
    background: #fff;
    color: #ee5c1e;
    cursor: pointer;
}

.package-photo-gallery__trigger:hover {
    background: #f8fafc;
    border-color: #94a3b8;
}

.package-photo-gallery__count {
    font-size: 0.75rem;
}

.package-photo-gallery__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

@media (min-width: 640px) {
    .package-photo-gallery__grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (min-width: 768px) {
    .package-photo-gallery__grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (min-width: 1024px) {
    .package-photo-gallery__grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
}

@media (min-width: 1280px) {
    .package-photo-gallery__grid {
        grid-template-columns: repeat(6, minmax(0, 1fr));
    }
}

.package-photo-gallery__add {
    display: flex;
    aspect-ratio: 1 / 1;
    width: 100%;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border: 1px dashed #cbd5e1;
    border-radius: 0.5rem;
    background: #f8fafc;
    color: #64748b;
    cursor: pointer;
}

.package-photo-gallery__add:hover {
    border-color: #94a3b8;
    background: #f1f5f9;
}

.package-photo-gallery__add > i {
    font-size: 1.5rem;
}

.package-photo-gallery__item {
    position: relative;
    min-width: 0;
}

.package-photo-gallery__link {
    display: block;
    color: inherit;
    text-decoration: none;
}

.package-photo-gallery__preview {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #f8fafc;
    cursor: zoom-in;
}

.package-photo-gallery__preview:hover {
    border-color: #94a3b8;
}

.package-photo-gallery__image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.package-photo-gallery__file {
    display: flex;
    width: 100%;
    aspect-ratio: 1 / 1;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #f8fafc;
    color: #475569;
    cursor: pointer;
}

.package-photo-gallery__file > i {
    font-size: 2.25rem;
    color: #dc2626;
}

.package-photo-gallery__file:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.package-photo-gallery__name {
    margin-top: 0.375rem;
    overflow: hidden;
    font-size: 0.75rem;
    line-height: 1.25rem;
    text-align: center;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.package-photo-gallery__pending-label {
    display: block;
    color: #d97706;
    font-size: 0.6875rem;
}

.package-photo-gallery__delete {
    position: absolute;
    top: 0.375rem;
    right: 0.375rem;
    display: grid;
    width: 28px;
    height: 28px;
    place-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 9999px;
    background: #fff;
    color: #dc2626;
    cursor: pointer;
}

.package-photo-gallery__delete:hover {
    background: #fef2f2;
}

.package-photo-gallery__removed {
    margin-top: 1rem;
    padding: 0.75rem;
    border: 1px solid #fde68a;
    border-radius: 0.5rem;
    background: #fffbeb;
}

.package-photo-gallery__removed-title {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: #92400e;
}

.package-photo-gallery__removed-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.375rem 0;
    font-size: 0.8125rem;
}

.package-photo-gallery__removed-item > span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.package-photo-gallery__removed-item > button {
    flex-shrink: 0;
    color: #2563eb;
    text-decoration: underline;
}

.package-photo-gallery__empty {
    display: flex;
    min-height: 150px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: #94a3b8;
}

.package-photo-gallery__empty > i {
    font-size: 2rem;
}
</style>
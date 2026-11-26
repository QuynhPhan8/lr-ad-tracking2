<script setup>
import {
    computed,
    ref,
    watch,
    useTemplateRef,
} from 'vue';

import FileGalleryItem from './FileGalleryItem.vue';
import GModalDialog from '@/Components/GModalDialog.vue';
import { useLightbox } from '@/Composables/useLightbox';

import 'glightbox/dist/css/glightbox.css';

/*
|--------------------------------------------------------------------------
| Props
|--------------------------------------------------------------------------
*/

const props = defineProps({
    /**
     * Storage paths
     *
     * [
     *     "don-hangs/1/sender/a.jpg",
     *     "don-hangs/1/sender/b.pdf"
     * ]
     */
    photos: {
        type: Array,
        default: () => [],
    },

    /**
     * Public URLs
     *
     * [
     *     "/storage/don-hangs/1/sender/a.jpg",
     *     "/storage/don-hangs/1/sender/b.pdf"
     * ]
     */
    photoUrls: {
        type: Array,
        default: () => [],
    },

    /**
     * Modal title
     */
    title: {
        type: String,
        default: 'Ảnh / File',
    },

    /**
     * API upload
     */
    addFileUrl: {
        type: String,
        required: true,
    },

    /**
     * API delete
     */
    removeFileUrl: {
        type: String,
        required: true,
    },

    /**
     * Cho phép thêm file
     */
    showAdd: {
        type: Boolean,
        default: true,
    },

    /**
     * Cho phép xóa file
     */
    showDelete: {
        type: Boolean,
        default: true,
    },

    /**
     * Loại file cho phép upload
     */
    accept: {
        type: String,
        default: 'image/*,.pdf',
    },
});

/*
|--------------------------------------------------------------------------
| Emits
|--------------------------------------------------------------------------
*/

const emit = defineEmits([
    'update:photos',
    'uploaded',
    'deleted',
]);

/*
|--------------------------------------------------------------------------
| Modal
|--------------------------------------------------------------------------
*/

const showGallery = ref(false);

const open = () => {
    showGallery.value = true;
};

const close = () => {
    showGallery.value = false;
};

/*
|--------------------------------------------------------------------------
| State
|--------------------------------------------------------------------------
*/

const fileInput = useTemplateRef('fileInput');
const gallery = useTemplateRef('gallery');

const uploading = ref(false);
const deleting = ref(false);

/*
|--------------------------------------------------------------------------
| Gallery ID
|--------------------------------------------------------------------------
*/

const galleryId = `file-gallery-${Math.random()
    .toString(36)
    .substring(2, 10)}`;

/*
|--------------------------------------------------------------------------
| Files
|--------------------------------------------------------------------------
*/

const files = ref([]);

const syncFiles = () => {
    const existingFiles = new Map(
        files.value.map(file => [file.path, file])
    );

    files.value = (props.photos || []).map((path, index) => {
        const existing = existingFiles.get(path);
        const name = path?.split('/').pop() || '';
        const extension = name.split('.').pop()?.toLowerCase();

        return {
            path,
            url: props.photoUrls?.[index] || existing?.url || '',
            name,
            file_type: extension === 'pdf' ? 'pdf' : 'image',
        };
    });
};

watch(
    () => [props.photos, props.photoUrls],
    syncFiles,
    {
        immediate: true,
        deep: true,
    }
);

/*
|--------------------------------------------------------------------------
| Lightbox
|--------------------------------------------------------------------------
*/

useLightbox({
    selector: `#${galleryId} .glightbox`,
    observe: true,
    observeTarget: gallery,
});

/*
|--------------------------------------------------------------------------
| Upload
|--------------------------------------------------------------------------
*/

const openFilePicker = () => {
    if (uploading.value) {
        return;
    }

    fileInput.value?.click();
};

const uploadFiles = async (event) => {
    const selectedFiles = Array.from(event.target.files || []);

    if (!selectedFiles.length) {
        return;
    }

    uploading.value = true;

    try {
        for (const file of selectedFiles) {
            const formData = new FormData();
            formData.append('file', file);

            const response = await axios.post(
                props.addFileUrl,
                formData,
                {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                    },
                }
            );

            // Backend trả path và url bên trong response.data.data
            const uploaded = response.data?.data ?? response.data;

            const path = uploaded?.path;
            const url = uploaded?.url;

            if (!path || !url) {
                console.error('Upload response không hợp lệ:', response.data);
                throw new Error('Không nhận được đường dẫn file sau khi upload');
            }

            if (!files.value.some(item => item.path === path)) {
                const name = path.split('/').pop() || '';
                const extension = name.split('.').pop()?.toLowerCase();

                files.value.push({
                    path,
                    url,
                    name,
                    file_type: extension === 'pdf' ? 'pdf' : 'image',
                });
            }

            emit('uploaded', uploaded);
            emit('update:photos', files.value.map(file => file.path));
        }

        ToastSuccess(__('File đã được tải lên'));
    } catch (error) {
        console.error(error);

        ToastError(
            error.response?.data?.message ||
            __('Không thể tải file lên')
        );
    } finally {
        uploading.value = false;

        if (fileInput.value) {
            fileInput.value.value = '';
        }
    }
};

/*
|--------------------------------------------------------------------------
| Delete
|--------------------------------------------------------------------------
*/

const deleteFile = async (file) => {
    if (deleting.value) {
        return;
    }

    if (!confirm(
        __('Bạn chắc chắn muốn xoá file này?')
    )) {
        return;
    }

    deleting.value = true;

    try {
        await axios.delete(
            props.removeFileUrl,
            {
                data: {
                    path: file.path,
                },
            }
        );

        files.value = files.value.filter(
            item => item.path !== file.path
        );

        emit('deleted', file);
        emit('update:photos', files.value.map(file => file.path));

        ToastSuccess(__('File đã được xoá'));

    } catch (error) {
        console.error(error);

        ToastError(
            error.response?.data?.message ||
            __('Không thể xoá file')
        );
    } finally {
        deleting.value = false;
    }
};

/*
|--------------------------------------------------------------------------
| Open PDF / other file
|--------------------------------------------------------------------------
*/

const openFile = (file) => {
    if (!file.url) {
        return;
    }

    window.open(
        file.url,
        '_blank',
        'noopener,noreferrer'
    );
};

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
</script>

<template>
    <GModalDialog max-width="xl" :show="showGallery" @close="close">
        <template #title>
            {{ title }}
        </template>

        <template #content>
            <div :id="galleryId" ref="gallery" class="file-gallery">
                <div class="file-gallery__grid">

                    <button v-if="showAdd" type="button" class="file-gallery__add" :disabled="uploading"
                        @click="openFilePicker">
                        <i v-if="!uploading" class="bi bi-plus-lg"></i>
                        <i v-else class="bi bi-arrow-repeat file-gallery__loading"></i>
                        <span>
                            {{
                                uploading
                                    ? __('Đang tải...')
                                    : __('Thêm file')
                            }}
                        </span>
                    </button>

                    <!--
                    |--------------------------------------------------------------------------
                    | Files
                    |--------------------------------------------------------------------------
                    -->

                    <template v-for="file in files" :key="file.path">

                        <div v-if="file.file_type === 'image'" class="file-gallery__item">
                            <a :href="file.url" :data-title="file.name" class="glightbox">
                                <div class="file-gallery__preview">
                                    <img :src="file.url" :alt="file.name" class="file-gallery__image" />
                                </div>
                            </a>
                            <div class="file-gallery__name" :title="file.name">
                                {{ file.name }}
                            </div>

                            <button v-if="showDelete" type="button" class="file-gallery__delete" v-tooltip
                                :aria-label="__('Xóa')" :disabled="deleting" @click.stop="deleteFile(file)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        <!-- PDF / FILE -->
                        <FileGalleryItem v-else :item="file" :show-delete="showDelete && !deleting
                            " @click="openFile" @delete="deleteFile" />

                    </template>
                </div>

                <!--
                |--------------------------------------------------------------------------
                | Empty
                |--------------------------------------------------------------------------
                -->

                <div v-if="!files.length && !showAdd" class="file-gallery__empty">
                    <i class="bi bi-folder2-open"></i>

                    <span>
                        {{ __('Chưa có ảnh/file') }}
                    </span>
                </div>

                <!--
                |--------------------------------------------------------------------------
                | Hidden input
                |--------------------------------------------------------------------------
                -->

                <input ref="fileInput" type="file" class="hidden" multiple :accept="accept" @change="uploadFiles" />
            </div>
        </template>

        <template #footer>
            <button type="button" class="button" @click="close">
                {{ __('Đóng') }}
            </button>
        </template>
    </GModalDialog>
</template>

<style scoped>
.file-gallery__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

@media (min-width: 640px) {
    .file-gallery__grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (min-width: 768px) {
    .file-gallery__grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (min-width: 1024px) {
    .file-gallery__grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
}

@media (min-width: 1280px) {
    .file-gallery__grid {
        grid-template-columns: repeat(6, minmax(0, 1fr));
    }
}

/*
|--------------------------------------------------------------------------
| Add
|--------------------------------------------------------------------------
*/

.file-gallery__add {
    width: 100%;
    aspect-ratio: 1 / 1;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    gap: 0.5rem;

    border: 1px dashed #cbd5e1;
    border-radius: 0.5rem;

    background: #f8fafc;
    color: #64748b;

    cursor: pointer;

    transition:
        background 0.2s,
        border-color 0.2s;
}

.file-gallery__add:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}

.file-gallery__add:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.file-gallery__add>i {
    font-size: 1.5rem;
}

/*
|--------------------------------------------------------------------------
| Item
|--------------------------------------------------------------------------
*/

.file-gallery__item {
    position: relative;
    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Image
|--------------------------------------------------------------------------
*/

.file-gallery__item>a {
    display: block;
    color: inherit;
    text-decoration: none;
}

.file-gallery__preview {
    position: relative;

    width: 100%;
    aspect-ratio: 1 / 1;

    overflow: hidden;

    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;

    background: #f8fafc;

    cursor: pointer;

    transition:
        border-color 0.2s,
        box-shadow 0.2s;
}

.file-gallery__preview:hover {
    border-color: #94a3b8;

    box-shadow:
        0 1px 3px rgba(0, 0, 0, 0.08);
}

.file-gallery__image {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;
}

/*
|--------------------------------------------------------------------------
| Name
|--------------------------------------------------------------------------
*/

.file-gallery__name {
    margin-top: 0.375rem;

    overflow: hidden;

    font-size: 0.75rem;
    line-height: 1.25rem;

    text-align: center;

    text-overflow: ellipsis;
    white-space: nowrap;
}

/*
|--------------------------------------------------------------------------
| Delete
|--------------------------------------------------------------------------
*/

.file-gallery__delete {
    position: absolute;

    top: 0.375rem;
    right: 0.375rem;

    width: 28px;
    height: 28px;

    display: grid;
    place-items: center;

    border: 1px solid #e5e7eb;
    border-radius: 9999px;

    background: white;
    color: #dc2626;

    opacity: 0;
    transform: translateY(-4px);

    cursor: pointer;

    transition:
        opacity 0.2s,
        transform 0.2s;
}

.file-gallery__item:hover .file-gallery__delete {
    opacity: 1;
    transform: translateY(0);
}

.file-gallery__delete:hover {
    background: #fef2f2;
}

.file-gallery__delete:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/*
|--------------------------------------------------------------------------
| Empty
|--------------------------------------------------------------------------
*/

.file-gallery__empty {
    min-height: 180px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    gap: 0.5rem;

    color: #94a3b8;
}

.file-gallery__empty i {
    font-size: 2rem;
}

/*
|--------------------------------------------------------------------------
| Loading
|--------------------------------------------------------------------------
*/

.file-gallery__loading {
    animation:
        file-gallery-spin 1s linear infinite;
}

@keyframes file-gallery-spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>
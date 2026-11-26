<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
    photoUrls: {
        type: Array,
        default: () => [],
    },
    photoCount: {
        type: Number,
        default: 0,
    },
    title: {
        type: String,
        default: 'Xem ảnh',
    },
});

const isOpen = ref(false);
const isImageOpen = ref(false);
const currentIndex = ref(0);

const files = computed(() => {
    return (props.photoUrls || [])
        .filter(Boolean)
        .map((item) => {
            const url = typeof item === 'string' ? item : item.url;

            const name = typeof item === 'string'
                ? getFileName(item)
                : (item.name || getFileName(url));

            const isPdf = typeof item === 'object' && item.type
                ? item.type === 'application/pdf'
                : /\.pdf(?:[?#].*)?$/i.test(url || '');

            return {
                url,
                name,
                isPdf,
            };
        })
        .filter((file) => file.url);
});

const getFileName = (url) => {
    if (!url) return 'Tệp đính kèm';

    try {
        const pathname = new URL(url, window.location.origin).pathname;
        return decodeURIComponent(pathname.split('/').pop()) || 'Tệp đính kèm';
    } catch {
        return 'Tệp đính kèm';
    }
};

const openPreview = () => {
    if (!files.value.length) return;

    isOpen.value = true;
};

const closePreview = () => {
    isOpen.value = false;
    isImageOpen.value = false;
};

const openImage = (index) => {
    currentIndex.value = index;
    isImageOpen.value = true;
};

const imageFiles = computed(() => {
    return files.value.filter((file) => !file.isPdf);
});

const currentImage = computed(() => {
    return imageFiles.value[currentIndex.value];
});

const previous = () => {
    if (currentIndex.value > 0) {
        currentIndex.value--;
    }
};

const next = () => {
    if (currentIndex.value < imageFiles.value.length - 1) {
        currentIndex.value++;
    }
};

const openPdf = (url) => {
    window.open(url, '_blank', 'noopener,noreferrer');
};

// Đóng modal bằng phím Escape
const handleKeydown = (event) => {
    if (event.key === 'Escape') {
        if (isImageOpen.value) {
            isImageOpen.value = false;
        } else {
            closePreview();
        }
    }

    if (isImageOpen.value && event.key === 'ArrowLeft') {
        previous();
    }

    if (isImageOpen.value && event.key === 'ArrowRight') {
        next();
    }
};

watch(isOpen, (value) => {
    if (value) {
        window.addEventListener('keydown', handleKeydown);
    } else {
        window.removeEventListener('keydown', handleKeydown);
    }
});
</script>

<template>
    <div class="photo-preview">
        <!-- Nút mở danh sách file -->
        <button
            v-if="photoCount > 0"
            type="button"
            class="photo-preview__button"
            :title="title"
            @click.stop="openPreview"
        >
            <i class="bi bi-images"></i>
            <span>{{ photoCount }}</span>
        </button>

        <Teleport to="body">
            <!-- Modal danh sách ảnh/file -->
            <div
                v-if="isOpen"
                class="photo-preview__overlay"
                @click.self="closePreview"
            >
                <div class="photo-preview__list-modal">
                    <div class="photo-preview__header">
                        {{ title }}
                    </div>

                    <div class="photo-preview__list">
                        <div
                            v-for="(file, index) in files"
                            :key="file.url + index"
                            class="photo-preview__item"
                        >
                            <!-- File PDF -->
                            <button
                                v-if="file.isPdf"
                                type="button"
                                class="photo-preview__thumbnail photo-preview__pdf"
                                :title="`Mở ${file.name}`"
                                @click="openPdf(file.url)"
                            >
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                            </button>

                            <!-- File ảnh -->
                            <button
                                v-else
                                type="button"
                                class="photo-preview__thumbnail"
                                :title="`Xem ${file.name}`"
                                @click="openImage(imageFiles.findIndex(image => image.url === file.url))"
                            >
                                <img
                                    :src="file.url"
                                    :alt="file.name"
                                    loading="lazy"
                                />
                            </button>

                            <div
                                class="photo-preview__filename"
                                :title="file.name"
                            >
                                {{ file.name }}
                            </div>
                        </div>

                        <div
                            v-if="!files.length"
                            class="photo-preview__empty"
                        >
                            Không có file đính kèm.
                        </div>
                    </div>

                    <div class="photo-preview__footer">
                        <button
                            type="button"
                            class="photo-preview__close-list"
                            @click="closePreview"
                        >
                            Đóng
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal xem ảnh lớn -->
            <div
                v-if="isOpen && isImageOpen && currentImage"
                class="photo-preview__image-overlay"
                @click.self="isImageOpen = false"
            >
                <div class="photo-preview__image-modal">
                    <button
                        type="button"
                        class="photo-preview__close-image"
                        aria-label="Đóng"
                        @click="isImageOpen = false"
                    >
                        &times;
                    </button>

                    <div class="photo-preview__image-content">
                        <button
                            v-if="imageFiles.length > 1"
                            type="button"
                            class="photo-preview__nav"
                            :disabled="currentIndex === 0"
                            @click="previous"
                        >
                            &#10094;
                        </button>

                        <img
                            :src="currentImage.url"
                            :alt="currentImage.name"
                        />

                        <button
                            v-if="imageFiles.length > 1"
                            type="button"
                            class="photo-preview__nav"
                            :disabled="currentIndex === imageFiles.length - 1"
                            @click="next"
                        >
                            &#10095;
                        </button>
                    </div>

                    <div class="photo-preview__counter">
                        {{ currentIndex + 1 }} / {{ imageFiles.length }}
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<style scoped>
.photo-preview {
    display: inline-flex;
    align-items: center;
}

.photo-preview__button {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 4px;
    border: none;
    background: transparent;
    color: #ee5c1e;
    cursor: pointer;
    font-size: 14px;
}

.photo-preview__button:hover {
    color: #c94710;
}

.photo-preview__button i {
    font-size: 16px;
}

/* Modal danh sách file */
.photo-preview__overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgb(0 0 0 / 45%);
}

.photo-preview__list-modal {
    display: flex;
    flex-direction: column;
    width: min(700px, 95vw);
    max-height: 85vh;
    overflow: hidden;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 5px 20px rgb(0 0 0 / 20%);
}

.photo-preview__header {
    padding: 16px 24px;
    color: #4b5563;
    font-size: 18px;
    font-weight: 600;
}

.photo-preview__list {
    display: flex;
    flex-wrap: wrap;
    align-content: flex-start;
    gap: 16px;
    min-height: 120px;
    padding: 0 24px 18px;
    overflow-y: auto;
}

.photo-preview__item {
    width: 90px;
    min-width: 0;
}

.photo-preview__thumbnail {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 90px;
    height: 90px;
    overflow: hidden;
    padding: 0;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f9fafb;
    cursor: pointer;
}

.photo-preview__thumbnail img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-preview__thumbnail:hover {
    border-color: #ee5c1e;
}

.photo-preview__pdf {
    color: #dc2626;
    font-size: 42px;
}

.photo-preview__filename {
    margin-top: 6px;
    overflow: hidden;
    color: #6b7280;
    font-size: 12px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.photo-preview__empty {
    padding: 12px 0;
    color: #6b7280;
}

.photo-preview__footer {
    display: flex;
    justify-content: flex-end;
    padding: 16px 24px;
    border-top: 1px solid #e5e7eb;
    background: #f3f4f6;
}

.photo-preview__close-list {
    padding: 6px 16px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: white;
    color: #374151;
    cursor: pointer;
}

.photo-preview__close-list:hover {
    background: #f9fafb;
}

/* Modal xem ảnh lớn */
.photo-preview__image-overlay {
    position: fixed;
    inset: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgb(0 0 0 / 85%);
}

.photo-preview__image-modal {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 95vw;
    max-height: 95vh;
}

.photo-preview__close-image {
    position: absolute;
    top: -36px;
    right: 0;
    border: none;
    background: transparent;
    color: white;
    font-size: 32px;
    line-height: 1;
    cursor: pointer;
}

.photo-preview__image-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.photo-preview__image-content img {
    display: block;
    max-width: min(80vw, 1100px);
    max-height: 82vh;
    object-fit: contain;
}

.photo-preview__nav {
    flex-shrink: 0;
    border: none;
    background: transparent;
    color: white;
    font-size: 28px;
    cursor: pointer;
}

.photo-preview__nav:disabled {
    opacity: 0.3;
    cursor: default;
}

.photo-preview__counter {
    margin-top: 10px;
    color: white;
}
</style>
<script setup>
const props = defineProps({
    item: {
        type: Object,
        required: true,
    },

    showDelete: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits([
    'click',
    'delete',
]);

const selectFile = () => {
    emit('click', props.item);
};

const deleteFile = () => {
    emit('delete', props.item);
};
</script>

<template>
    <div class="file-gallery-item">

        <!-- Preview -->
        <div
            class="file-gallery-item__preview"
            @click="selectFile"
        >
            <!-- Image -->
            <img
                v-if="item.file_type === 'image'"
                :src="item.url"
                :alt="item.name"
                class="w-full h-full object-cover"
                @error="(event) => {
        console.error('Ảnh tải thất bại:', {
            src: event.target.src,
            currentSrc: event.target.currentSrc,
            complete: event.target.complete,
            naturalWidth: event.target.naturalWidth,
            naturalHeight: event.target.naturalHeight,
        });
    }"
            />

            <!-- PDF -->
            <div
                v-else-if="item.file_type === 'pdf'"
                class="file-gallery-item__pdf"
            >
                <i class="bi bi-file-earmark-pdf"></i>

                <span>PDF</span>
            </div>

            <!-- Other file -->
            <div
                v-else
                class="file-gallery-item__file"
            >
                <i class="bi bi-file-earmark"></i>
            </div>
        </div>

        <!-- File name -->
        <div
            class="file-gallery-item__name"
            :title="item.name"
        >
            {{ item.name }}
        </div>

        <!-- Delete -->
        <button
            v-if="showDelete"
            type="button"
            class="file-gallery-item__delete"
            v-tooltip
            :aria-label="__('Xóa')"
            @click.stop="deleteFile"
        >
            <i class="bi bi-trash"></i>
        </button>

    </div>
</template>

<style scoped>
.file-gallery-item {
    position: relative;

    min-width: 0;
}

.file-gallery-item__preview {
    position: relative;

    width: 100%;
    aspect-ratio: 1 / 1;

    overflow: hidden;

    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;

    background: #f8fafc;

    cursor: pointer;

    transition: border-color 0.2s, box-shadow 0.2s;
}

.file-gallery-item__preview:hover {
    border-color: #94a3b8;

    box-shadow:
        0 1px 3px rgba(0, 0, 0, 0.08);
}

.file-gallery-item__pdf,
.file-gallery-item__file {
    width: 100%;
    height: 100%;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    gap: 0.25rem;
}

.file-gallery-item__pdf {
    color: #dc2626;
}

.file-gallery-item__pdf i {
    font-size: 3rem;
}

.file-gallery-item__pdf span {
    font-size: 0.75rem;
    font-weight: 600;
}

.file-gallery-item__file {
    color: #64748b;
}

.file-gallery-item__file i {
    font-size: 3rem;
}

.file-gallery-item__name {
    margin-top: 0.375rem;

    overflow: hidden;

    font-size: 0.75rem;
    line-height: 1.25rem;

    text-align: center;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-gallery-item__delete {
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

.file-gallery-item:hover .file-gallery-item__delete {
    opacity: 1;
    transform: translateY(0);
}

.file-gallery-item__delete:hover {
    background: #fef2f2;
}
</style>
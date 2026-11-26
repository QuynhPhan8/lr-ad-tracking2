<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { nanoid } from 'nanoid';
import GDialog from '@/Components/GDialog.vue';

const props = defineProps({
    modelValue: {
        type: String,
    },

    photoUrl: {
        type: String,
    },

    photoAlt: {
        type: String,
    },

    previewWidth: {
        type: String,
        default: '150px',
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    readonly: {
        type: Boolean,
        default: false, // Mặc định không phải readonly
    },
});

const filePickerPrefix = usePage().props.backend_prefix;
const dialog = ref(null);

const emit = defineEmits(['update:modelValue']);
const iframeSrc = ref('');

const currentPhotoUrl = computed(() => props.photoUrl);

const selectNewPhoto = () => {
    if (!props.readonly) {
        iframeSrc.value = `/${filePickerPrefix}/elfinder/filepicker/` + props.id + '?type=image';
        dialog.value.showModal();
    }
    // iframeSrc.value = `/${filePickerPrefix}/elfinder/filepicker/` + props.id + '?type=image';
    // dialog.value.showModal();
};

const deletePhoto = () => {
    if (!props.readonly) {
        emit('update:modelValue', null);
        currentPhotoUrl.value = null;
    }
    // emit('update:modelValue', null);
    // currentPhotoUrl.value = null;
};

window.addEventListener('file-selected', function (e) {
    let { url, path, target } = e.detail;
    if (target == props.id) {
        currentPhotoUrl.value = '/' + url;
        emit('update:modelValue', '/' + url);
        dialog.value.close();
    }
})

</script>
<template>
    <div>

        <!-- Current Profile Photo -->
        <div v-show="currentPhotoUrl" class="">
            <img :src="currentPhotoUrl" :alt="photoAlt" class="aspect-square object-cover border border-slate-300 rounded p-1" :style="{ width: previewWidth }">
            <p class="mt-3 py-1 px-2 border border-dashed border-gray-300 truncate"><a :href="currentPhotoUrl" target="_blank" class=""><i class="bi bi-box-arrow-up-right"></i> {{ __('Xem hình') }}</a></p>
        </div>

        <button  v-if="!readonly" class="button is-dark is-sm mt-2 mr-2" type="button" @click.prevent="selectNewPhoto">
            {{ __('Chọn hình') }}
        </button>

        <button
            v-if="!readonly && currentPhotoUrl"
            type="button"
            class="mt-2 button is-dark is-sm"
            @click.prevent="deletePhoto"
        >
            {{ __('Gỡ bỏ hình') }}
        </button>


    </div>

    <GDialog ref="dialog" max-width="4xl">
        <template #title>
            <h3 class="text-xl">Image picker</h3>
        </template>
        <template #content>
            <iframe :src="iframeSrc" height="600" width="100%" title="Image picker"></iframe>
        </template>
    </GDialog>
</template>

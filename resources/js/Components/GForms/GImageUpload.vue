<script setup>
import { ref, computed, watch } from 'vue';
import { nanoid } from 'nanoid';
import { router } from '@inertiajs/vue3';

const props = defineProps({

    /**
     * Đường dẫn hình hiện tại,
     * Dùng xác định model có hình hay không
     *
     * có trường hợp có photoUrl nhưng không có hình trong db,
     * khi đó photoUrl chỉ là placeholder cho đỡ trống chỗ
     * */
    photoPath: {
        type: String,
        default: ''
    },

    /**
     * Url hình hiện tại
     * Dùng để hiển thị hình khi mới load
     *
     * có thể là hình placeholder nếu model không có hình trong db
     * */
    photoUrl: {
        type: String,
    },

    /** Kích thước hình preview */
    previewWidth: {
        type: String,
        default: '150px',
    },

    /** id của file input */
    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    /**
     * Url để gửi request khi nhấn nút Save
     * Nếu không có url, khi nhấn Save sẽ emit event 'saving' để parent component tự xử lý
     * */
    saveUrl: {
        type: String,
        default: '',
    },

    /**
     * Url để gửi request khi nhấn nút Xoá hình
     * Nếu không có url, khi nhấn Xoá hình sẽ emit event 'deleting' để parent component tự xử lý
     * */
    deleteUrl: {
        type: String,
        default: ''
    }
});

const photoPreview = ref(null);
const photoInput = ref(null);
const initPhoto = ref(props.photoPath);
const initPhotoUrl = ref(props.photoUrl);
const showMessageSuccess = ref(false);
const submitting = ref(false);

const emit = defineEmits(['saving', 'saved', 'deleting', 'deleted']);

function selectNewPhoto()
{
    photoInput.value.click();
}

function updatePhotoPreview()
{
    const photo = photoInput.value.files[0];

    if (! photo) return;

    const reader = new FileReader();

    reader.onload = (e) => {
        photoPreview.value = e.target.result;
    };

    reader.readAsDataURL(photo);
}

function removePreviewPhoto()
{
    photoPreview.value = null;

    if (photoInput.value?.value) {
        photoInput.value.value = null;
    }
}

function savePhoto()
{
    if (!photoInput.value.files || !photoInput.value.files.length) {
        return;
    }

    emit('saving', photoInput.value.files[0]);

    if (!props.saveUrl) {
        return;
    }

    /** dùng form data khi gửi request có file */
    var formData = new FormData();
    formData.append('photo', photoInput.value.files[0]);

    submitting.value = true;

    /** dùng post khi gửi request có file */
    axios.post(props.saveUrl, formData)
        .then((response) => {
            const data = response.data;

            if (data.photo_path) {
                initPhoto.value = data.photo_path;
                initPhotoUrl.value = data.photo_url;
                removePreviewPhoto();
            }

            afterSubmit('saved');
        });
}

function deletePhoto()
{
    emit('deleting');

    if (!props.deleteUrl) {
        return;
    }

    submitting.value = true;

    axios.delete(props.deleteUrl)
        .then((response) => {
            const data = response.data;
            initPhoto.value = null;
            initPhotoUrl.value = data.photo_url;
            removePreviewPhoto();

            afterSubmit('deleted');
        });
}

function afterSubmit(event)
{
    submitting.value = false;
    emit(event);
    showMessageSuccess.value = true;
    setTimeout(() => { showMessageSuccess.value = false }, 3000)
}

</script>

<template>
    <!-- Profile Photo -->
    <div>
        <!-- Profile Photo File Input -->
        <input type="file"
            :id="id"
            ref="photoInput"
            class="form-input hidden"
            @change="updatePhotoPreview"
        >

        <!-- Current Profile Photo -->
        <div v-show="! photoPreview && initPhotoUrl">
            <img :src="initPhotoUrl" class="aspect-square object-cover border border-slate-300 rounded p-1" :style="{ width: previewWidth }">
        </div>

        <!-- Photo Preview from file input -->
        <div v-if="photoPreview" class="border border-slate-300 rounded p-1" :style="{width: previewWidth}">
            <span
                class="block object-cover bg-cover bg-no-repeat bg-center aspect-square "
                :style="{ backgroundImage: 'url(\'' + photoPreview +'\')' }"
            />
        </div>

        <!-- nút bấm chọn hình -->
        <div class="mt-2 space-x-4">
            <a href="#" class="" @click.prevent="selectNewPhoto">
                {{ __('Chọn hình') }}
            </a>

            <a href="#" v-if="photoPreview" type="button" class="text-gray-600" @click.prevent="removePreviewPhoto" >
                {{ __('Huỷ chọn hình') }}
            </a>
        </div>

        <!-- nút bấm form -->
        <div class="mt-2 flex gap-2 items-center">
            <button class="button is-primary" @click.prevent="savePhoto" :disabled="submitting">
                {{ __('Lưu lại') }}
            </button>

            <button class="button is-plain is-danger" v-if="initPhoto" @click.prevent="deletePhoto" :disabled="submitting">
                {{ __('Xoá hình') }}
            </button>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="showMessageSuccess" class="text-gray-600">{{ __('Saved.') }}</p>
            </Transition>
        </div>
    </div>
</template>
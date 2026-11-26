<script setup>
import { ref, computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { nanoid } from 'nanoid';
import GDialog from '@/Components/GDialog.vue';

const props = defineProps({
    modelValue: {
        type: String,
    },

    fileUrl: {
        type: String,
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },
});

const filePickerPrefix = usePage().props.backend_prefix;
const iframeSrc = ref('');

const preview = ref({
    type: '',
    value: '',
    color: '',
});

const currentFileUrl = ref(props.fileUrl);

const dialog = ref(null);

const emit = defineEmits(['update:modelValue']);

const selectNewFile = () => {
    iframeSrc.value = `/${filePickerPrefix}/elfinder/filepicker/` + props.id;
    dialog.value.showModal();
};

const removeFile = () => {
    emit('update:modelValue', null);
    currentFileUrl.value = null;
};

function isImage(fileName) {
	let ext = getFileExtension(fileName);
	let images = ['png', 'gif', 'bmp', 'jpg', 'jpeg', 'svg'];

	return images.includes(ext);
}

function getFileExtension(fileName) {
	return fileName.split('.').pop().toLowerCase();
};

function getPreview(file) {
    if (!file) return;

    if (isImage(file)) {
        preview.value = {
			value: file,
			type: 'image',
			color: ''
		};
    } else {
        let ext = getFileExtension(file);
		let type = 'file';
		let icon = 'bi-file-earmark-arrow-up';
		let color = 'text-gray-600';
		switch (ext) {
			case 'mp4':
			case 'ogg':
			case 'webm':
				type = 'video';
				icon = 'bi-file-earmark-play';
				break;
			case 'doc':
			case 'docx':
				type = 'word';
				icon = 'bi-file-earmark-word';
				color = 'text-blue-600';
				break;
			case 'xls':
			case 'xlsx':
				type = 'excel';
				icon = 'bi-file-earmark-spreadsheet';
				color = 'text-green-600';
				break;
			case 'ppt':
			case 'pptx':
				type = 'excel';
				icon = 'bi-file-earmark-ppt';
				color = 'text-orange-600';
				break;
			case 'pdf':
				type = 'excel';
				icon = 'bi-file-earmark-pdf';
				color = 'text-rose-600';
				break;
			default:
				break;
		}

        preview.value = {
			value: icon,
			type: type,
			color: color
		};
    }
}

onMounted(() => {
    getPreview(props.modelValue);
});

window.addEventListener('file-selected', function (e) {
    let { url, path, target } = e.detail;
    if (target == props.id) {
        currentFileUrl.value = '/' + url;
        emit('update:modelValue', '/' + url);
        dialog.value.close();

        getPreview(url);
    }
});

</script>
<template>
    <div>
        <!-- Preview -->
        <div v-if="currentFileUrl" class="flex items-center justify-center">
            <div class="grow-0 border border-slate-300 rounded w-16 h-16 p-1 mr-3 flex items-center justify-center">
                <template v-if="preview">
                    <img v-if="preview.type === 'image'" :src="currentFileUrl" class="aspect-square w-25 object-cover">
                    <span v-else class="">
                        <i class="bi text-4xl" :class="[ preview.value, preview.color ]"></i>
                    </span>
                </template>
            </div>
            <!-- File name -->
            <div class="flex-1">
                <span class="break-all"><a :href="currentFileUrl" target="_blank"><i class="bi bi-box-arrow-up-right"></i> {{ currentFileUrl }}</a></span>
            </div>
        </div>
        <button class="button is-dark is-sm mt-2 mr-2" type="button" @click.prevent="selectNewFile">
            {{ __('Chọn file') }}
        </button>

        <button
            v-if="currentFileUrl"
            type="button"
            class="mt-2 button is-dark is-sm"
            @click.prevent="removeFile"
        >
            {{ __('Bỏ chọn file') }}
        </button>
    </div>

    <GDialog ref="dialog" max-width="4xl">
        <template #title>
            <h3 class="text-xl">File picker</h3>
        </template>
        <template #content>
            <iframe :src="iframeSrc" height="600" width="100%" title="File picker"></iframe>
        </template>
    </GDialog>
</template>

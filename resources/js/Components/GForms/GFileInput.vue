<script setup>
import { ref, computed } from "vue";

const props = defineProps({
	modelValue: Array,
	accept: String,
});

const emit = defineEmits(['update:modelValue']);

const fileElems = ref([]);
const files = ref([]);
const previews = ref([]);

function filesize(size) {
	var i = Math.floor(Math.log(size) / Math.log(1024))
	return (size / Math.pow(1024, i)).toFixed(2) * 1 + ' ' + ['B', 'kB', 'MB', 'GB', 'TB'][i]
}

function browse(e) {
	fileElems.value[e].click()
}

function addItem() {
	files.value.push({ file: null });
	fileElems.value.push(null);
}

function removeItem(index) {
	files.value.splice(index,1);
}

function getFileExtension(fileName) {
	return fileName.split('.').pop().toLowerCase();
};

function isImage(file) {
	let ext = getFileExtension(file.name);
	let images = ['png', 'gif', 'bmp', 'jpg', 'jpeg', 'svg'];

	return images.includes(ext);
}

function handleChange(item, index, event) {
	item.file = event.target.files["0"];

	if (isImage(item.file)) {
		const reader = new FileReader();

		reader.onload = (e) => {
			previews.value[index] = {
				value: e.target.result,
				type: 'image',
				color: ''
			};
		};

		reader.readAsDataURL(item.file);
	} else {
		let ext = getFileExtension(item.file.name);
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

		previews.value[index] = {
			value: icon,
			type: type,
			color: color
		};
	}

	emit('update:modelValue', files)
}

</script>

<template>
	<div class="mt-1">
		<div class="list-group-item" v-for="(item , index) in files">
			<div class="mb-2">
				<input type="file"
					:ref="el => { fileElems[index] = el }"
					:accept="accept"
					class="sr-only"
					@change="handleChange(item, index, $event)"
				>
				<!-- Chưa chọn file -->
				<div v-if="!item.file" class="p-2 border border-dashed border-gray-300 rounded-md">
					<button type="button"
						class="px-2 py-1 text-white font-medium bg-gray-500 hover:bg-gray-700 rounded-sm"
						@click="browse(index)">Browse</button>
				</div>
				<!-- Đã chọn file -->
				<div v-else class="p-2 flex flex-wrap border border-dashed border-gray-300 rounded-md">
					<!-- Remove button -->
					<span class="grow-0 text-rose-500 mr-3 cursor-pointer" @click="removeItem(index)" title="Remove">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
							stroke="currentColor" class="w-6 h-6">
							<path stroke-linecap="round" stroke-linejoin="round"
								d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
						</svg>
					</span>
					<!-- Preview -->
					<div class="grow-0 border border-slate-300 rounded w-16 h-16 p-1 mr-3 flex items-center justify-center">
						<template v-if="previews[index]">
							<span v-if="previews[index].type == 'image'"
								class="block w-full object-cover bg-cover bg-no-repeat bg-center aspect-square "
								:style="{ backgroundImage: 'url(\'' + previews[index].value +'\')' }"
							/>
							<span v-else class="">
								<i class="bi text-4xl" :class="[ previews[index].value, previews[index].color ]"></i>
							</span>
						</template>
			        </div>
					<!-- File name -->
					<div class="flex-1">
						<span class="break-all">{{ item.file.name }}</span> <span class="text-gray-500">({{ filesize(item.file.size) }})</span>
					</div>
				</div>
			</div>
		</div>

		<button type="button" @click="addItem"
			class="button is-dark is-sm">
			<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
				stroke="currentColor" class="h-4 w-4">
				<path stroke-linecap="round" stroke-linejoin="round"
					d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
			</svg>
			<span class="ml-1">Add file</span>
		</button>
	</div>
</template>


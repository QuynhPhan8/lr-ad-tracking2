<script setup>
import { computed, watch, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const style = computed(() => usePage().props.jetstream?.flash?.bannerStyle || 'success');
const message = computed(() => usePage().props.jetstream?.flash?.banner || '');
const time = computed(() => usePage().props.jetstream?.flash?.time || '');

function showToast() {
	if (!message.value) return;

	switch (style.value) {
		case 'success':
			ToastSuccess(message.value);
			break;

		case 'danger':
			ToastError(message.value);
			break;

		default:
			break;
	}
}

watch(time, async () => {
	showToast();
});

onMounted(() => {
	showToast();
});
</script>

<template>

</template>

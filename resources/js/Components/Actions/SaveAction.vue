<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    actionUrl: String,
    form: Object,
    method: {
        type: String,
        default: 'post',
    },
});

const emit = defineEmits(['saved', 'saving']);

function saveRecord() {
    emit('saving');
    props.form.submit(props.method, props.actionUrl, {
        onSuccess: () => {
            emit('saved');
        }
    });
}
</script>

<template>
    <button class="button is-primary" @click.prevent="saveRecord">{{ __('Lưu lại') }}</button>
</template>
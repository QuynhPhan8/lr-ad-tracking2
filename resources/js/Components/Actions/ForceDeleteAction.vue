<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    actionUrl: String,
    confirmTitle: {
        type: String,
        default: __('đối tượng')
    },
    confirmItem: {
        type: String,
        default: ''
    },
});

const emit = defineEmits(['deleting', 'deleted']);

async function forceDelete() {
    let itemName = props.confirmItem ? `<b>${props.confirmItem}</b>` : __('admin.alert.confirm_this_item', {'name': props.confirmTitle});

    const dialog = new ConfirmDialog({
        questionTitle: __('admin.alert.confirm_force_delete_title', { name: props.confirmTitle }),
        questionText: __('admin.alert.confirm_force_delete', { name: itemName }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        emit('deleting');
        router.delete(props.actionUrl, {
            onSuccess: () => {
                emit('deleted');
            },
        });
    }
}
</script>

<template>
    <button type="button" class="button is-danger is-plain" @click.prevent="forceDelete">{{ __('Xoá vĩnh viễn') }}</button>
</template>
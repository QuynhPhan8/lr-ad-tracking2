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

const emit = defineEmits(['restoring', 'restored']);

async function restore() {
    let itemName = props.confirmItem ? `<b>${props.confirmItem}</b>` : __('admin.alert.confirm_this_item', {'name': props.confirmTitle});

    const dialog = new ConfirmDialog({
        questionTitle: __('admin.alert.confirm_restore_title', { name: props.confirmTitle }),
        questionText: __('admin.alert.confirm_restore', { name: itemName }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        emit('restoring');
        /**
         * nếu dùng router.put thì onSuccess không fire được
         * nên dùng router.visit
         */
        router.visit(props.actionUrl, {
            method: 'put',
            preserveState: true,
            onSuccess: () => {
                emit('restored');
            },
        });
    }
}
</script>

<template>
    <button type="button" class="button is-primary is-secondary" @click.prevent="restore">{{ __('Khôi phục') }}</button>
</template>
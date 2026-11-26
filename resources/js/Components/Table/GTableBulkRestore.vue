<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import GDropdownLink from '@/Components/GDropdownLink.vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button', // link, button, a
    },
    actionUrl: String,
    recordLabel: {
        type: String,
        default: __('đối tượng')
    },
    table: Object,
});

const emit = defineEmits(['bulk_restored', 'bulk_restoring']);
const button = ref(null);

async function restoreRecord() {

    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_bulk_restore'),
        questionTitle: __('admin.alert.confirm_restore_title', { name: props.recordLabel })
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        emit('bulk_restoring');
        router.post(props.actionUrl,
            {
                'ids': props.table.getCheckedValues()
            },
            {
                preserveState: false,
                onStart: () => {
                    props.table.setLoadingState(true);
                },
                onFinish: () => {
                    props.table.setLoadingState(false);
                    emit('bulk_restored')
                },
            }
        );
    }
}

</script>

<template>
    <GDropdownLink ref="button" as="button" @click.prevent="restoreRecord">
        <slot><i class='bi bi-recycle text-success-500 mr-1'></i> {{ __('Khôi phục dòng được chọn') }}</slot>
    </GDropdownLink>
</template>
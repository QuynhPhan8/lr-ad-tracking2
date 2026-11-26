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

const emit = defineEmits(['bulk_deleted', 'bulk_deleting']);
const button = ref(null);

async function deleteRecord(e) {
    const dialog = new ConfirmDialog({
        questionText: __('admin.alert.confirm_bulk_delete'),
        questionTitle: __('admin.alert.confirm_delete_title', { name: props.recordLabel }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        emit('bulk_deleting');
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
                    emit('bulk_deleted')
                },
            }
        );
    }
}

</script>

<template>
    <GDropdownLink ref="button" as="button" @click.prevent="deleteRecord">
        <slot><i class='bi bi-trash text-danger-500 mr-1'></i> {{ __('Xoá dòng được chọn') }}</slot>
    </GDropdownLink>
</template>
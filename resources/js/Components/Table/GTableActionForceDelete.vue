<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button', // link, button, a
    },
    actionUrl: String,
    confirmTitle: {
        type: String,
        default: '',
    },
    confirmItem: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['forceDeleted', 'forceDeleting']);
const button = ref(null);

async function deleteRecord() {
    let table = button.value.closest('.table');

    let itemName = props.confirmItem ? `<b>${props.confirmItem}</b>` : __('admin.alert.confirm_this_row');

    const dialog = new ConfirmDialog({
        questionTitle: __('admin.alert.confirm_force_delete_title', { name: props.confirmTitle }),
        questionText: __('admin.alert.confirm_force_delete', { name: itemName }),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        emit('forceDeleting');
        router.delete(props.actionUrl, {
            onStart: () => {
                table.classList.add('is-loading');
            },
            onFinish: () => {
                table.classList.remove('is-loading');
                emit('forceDeleted')
            },
        });
    }
}

</script>

<template>
    <Link ref="button" v-if="type=='link'" as="button" @click.prevent="deleteRecord" v-tooltip="__('table.force_delete')">
        <slot><i class='bi bi-trash-fill text-danger-500 text-lg'></i></slot>
    </Link>
    <button ref="button" v-else-if="type == 'button'" type="button" @click.prevent="deleteRecord" v-tooltip="__('table.force_delete')">
        <slot><i class='bi bi-trash-fill text-danger-500 text-lg'></i></slot>
    </button>
    <a ref="button" v-else  @click.prevent="deleteRecord" v-tooltip="__('table.force_delete')">
        <slot><i class='bi bi-trash-fill text-danger-500 text-lg'></i></slot>
    </a>
</template>
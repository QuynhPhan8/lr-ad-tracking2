<script setup>
import GModal from './GModal.vue';

const emit = defineEmits(['close']);

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    maxWidth: {
        type: String,
        default: '2xl',
    },
    closeOnClickOutside: {
        type: Boolean,
        default: false,
    },
});

const close = () => {
    emit('close');
};
</script>

<template>
    <GModal
        :show="show"
        :size="maxWidth"
        :closeOnClickOutside="closeOnClickOutside"
        @close="close"
    >
        <div class="px-6 py-4">
            <div class="text-xl font-bold text-gray-600">
                <slot name="title" />
            </div>

            <div class="mt-4 text-gray-600">
                <slot name="content" />
            </div>
        </div>

        <div v-if="!!$slots.footer" class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-end">
            <slot name="footer" />
        </div>
    </GModal>
</template>

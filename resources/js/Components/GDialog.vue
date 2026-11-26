<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    maxWidth: {
        type: String,
        default: '2xl',
    },
});

const maxWidthClass = computed(() => {
    return {
        'sm': 'sm:max-w-sm',
        'md': 'sm:max-w-md',
        'lg': 'sm:max-w-lg',
        'xl': 'sm:max-w-xl',
        '2xl': 'sm:max-w-2xl',
        '3xl': 'sm:max-w-3xl',
        '4xl': 'sm:max-w-4xl',
        '5xl': 'sm:max-w-5xl',
    }[props.maxWidth];
});

const dialogElement = ref(null);

function showModal() {
    dialogElement.value.showModal();
}

function close() {
    dialogElement.value.close();
}

defineExpose({
    showModal,
    close,
});
</script>

<template>
    <teleport to="body">
        <dialog ref="dialogElement" class="bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:mx-auto mt-20 opacity-0 transition-[opacity,transform] duration-300 open:opacity-100 pointer-events-none open:pointer-events-auto" :class="maxWidthClass">
            <button type="button" class="text-gray-500 bg-white rounded-full absolute top-2 right-2 inline-flex items-center focus-visible:outline-0" @click.prevent="close">
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Close</span>
            </button>
            <div class="px-6 py-4 bg-white">
                <h3 class="font-bold text-lg text-gray-600 mb-4">
                    <slot name="title"></slot>
                </h3>
                <slot name="content"></slot>
            </div>
            <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-end space-x-2">
                <slot name="footer"></slot>
            </div>
        </dialog>
    </teleport>
</template>
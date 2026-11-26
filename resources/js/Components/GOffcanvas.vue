<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    isLoading: Boolean,
    extraClass: String,
    size: {
        type: String,
        default: 'md',
    },
    open: Boolean,
});

let isOpen = ref(false);

const toggle = () => {
    isOpen.value = !isOpen.value;
};

const show = () => {
    isOpen.value = true;
};

const hide = () => {
    isOpen.value = false;
};

const emit = defineEmits(["close"]);

const close = () => {
    emit('close');
}

const contentClass = computed(() => {
    let classes = props.extraClass;
    if (props.size === 'lg') {
        classes +=' xl:w-1/2 2xl:w-1/3';
    } else if (props.size ==='md') {
        classes +=' lg:w-1/3 2xl:w-1/4';
    } else if (props.size === 'sm') {
        classes +=' xl:w-1/4';
    } else {
        classes += ' ' + props.size;
    }

    return classes;
});

defineExpose({ toggle, show, hide });

</script>

<template>
    <teleport to="body">
        <div class="offcanvas">
            <div class="offcanvas-backdrop transition-all fixed inset-0 bg-gray-500 opacity-25 z-998" :class="{ 'open' : open }" @click="close"></div>
            <div class="offcanvas-content right-0 fixed z-999 h-screen overflow-y-auto bg-white w-11/12 md:min-w-1/2 xl:min-w-1/4 transition-transform top-0 transform-none shadow-lg" tabindex="-1" :class="[{ 'open' : open ,'is-loading' : isLoading }, contentClass ]">
                <button type="button" class="p-1 text-gray-400 bg-transparent absolute top-2.5 right-2.5 inline-flex items-center rounded-full hover:bg-gray-100 hover:text-gray-500"
                    @click="close">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
                <slot name="header"></slot>
                <slot name="content" />
            </div>
        </div>
    </teleport>
</template>
<style>
.offcanvas-content {
    top: var(--header-height);
    padding-bottom: calc(var(--header-height) + 40px);
    transform: translateX(100%);
}

.offcanvas-content.open {
    transform: translateX(0)
}

.offcanvas-backdrop {
    opacity: 0;
    visibility: hidden;
    /* display: none; */
}

.offcanvas-backdrop.open {
    /* opacity: 0.5; */
    visibility: visible;
}

.offcanvas-content.is-loading {

    /* backdrop */
    &:before {
        content: " ";
        display: block;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 9;
    }

    /* loading indicator */
    &:after {
        content: " ";
        display: block;
        width: 2rem;
        height: 2rem;
        border: 0.25em solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        @apply animate-spin text-indigo-500;
    }
}

.offcanvas-content::-webkit-scrollbar {
    width: 5px;
    height: 8px;
    background-color: #fff;
}

.offcanvas-content::-webkit-scrollbar-thumb {
    background-color: #aab7cf;
}

.offcanvas-header {
    @apply inline-flex items-center px-6 pt-6 text-lg font-semibold text-primary-700;
}
</style>
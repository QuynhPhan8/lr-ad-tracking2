<script setup>
import { computed, ref } from 'vue';
import IconChevronDown from '@/Components/Icons/IconChevronDown.vue';

const props = defineProps({
    align: {
        type: String,
        default: 'left',
    },

    width: {
        type: String,
        default: 'w-48',
    },

    hideIcon: {
        type: Boolean,
        defautl: false,
    },

    triggerClass: {
        type: String,
    },

    triggerIconClass: {
        type: String,
    },

    dropdownClass: {
        type: String,
        default: '',
    },

    contentClasses: {
        type: String,
        default: '',
    },
});

const open = ref(false);

const alignClass = computed(() => {
    if (props.align === 'left') {
        return 'origin-top-left left-0';
    }

    if (props.align === 'right') {
        return 'origin-top-right right-0';
    }

    return 'origin-top';
});

function close() {
    open.value = false;
}
</script>
<template>
    <div class="group relative dropdown" >
        <div tabindex="0" role="button" class="flex items-center" :class="triggerClass" @click="open = true">
            <slot name="trigger" /> <IconChevronDown v-if="!hideIcon" class="h-4 w-4" :class="triggerIconClass" />
        </div>

        <div v-show="open" class="fixed inset-0 z-40" @click="open = false" />

        <nav class="dropdown-menu rounded-md ring-1 ring-gray-300 bg-white  absolute transition-all z-50"
            :class="[width, alignClass, dropdownClass, open ? 'visible opacity-100 translate-y-1 ' : 'invisible opacity-0']"

        >
            <ul :class="contentClasses">
                <slot name="content" />
            </ul>
        </nav>
    </div>
</template>
<style>
    .dropdpwn-menu.open {
        @apply visible opacity-100 translate-y-1 z-[1];
    }
</style>
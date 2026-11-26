<script setup>

defineProps({
    type: {
        type: String,
        default: 'link', // link, button, a
    }
});

</script>

<template>
    <Link v-if="type=='link'" as="button" v-tooltip="__('table.edit')">
        <slot><i class='bi bi-pencil-square text-lg'></i></slot>
    </Link>
    <button v-else-if="type == 'button'" type="button" v-tooltip="__('table.edit')">
        <slot><i class='bi bi-pencil-square text-lg'></i></slot>
    </button>
    <a v-else v-tooltip="__('table.edit')">
        <slot><i class='bi bi-pencil-square text-lg'></i></slot>
    </a>
</template>
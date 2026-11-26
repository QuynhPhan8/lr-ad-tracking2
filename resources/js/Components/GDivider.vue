<script setup>
defineProps({
    padding: {
        type: String,
        default: 'py-8'
    }
})

</script>

<template>
    <div class="sm:block">
        <div :class="padding">
            <div class="border-t border-gray-200" role="separator" />
        </div>
    </div>
</template>
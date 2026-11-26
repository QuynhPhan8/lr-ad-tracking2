<script setup>
const props = defineProps({
    message: String,
});

</script>

<template>
    <div v-show="message">
        <p class="text-red-600">
            {{ message }}
        </p>
    </div>
</template>
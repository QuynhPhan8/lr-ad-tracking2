<script setup>
import { usePage } from '@inertiajs/vue3';
</script>

<template>
    <span>
        <img :src="usePage().props.app_logo" class="hidden md:inline-block" />
        <img :src="usePage().props.app_logo_mobile" class="inline-block md:hidden" />
    </span>

</template>

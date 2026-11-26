<script setup>
import { usePage } from '@inertiajs/vue3';
import HeaderMenuItem from "./HeaderMenuItem.vue";

const menu = usePage().props.appMenu;

</script>

<template>
    <div class="horizontal">
        <ul class="horizontal-menu hidden xl:flex font-semibold items-center">
            <HeaderMenuItem v-for="(item, index) in menu" :key="index" :item="item" />
        </ul>
    </div>
</template>
<style>
.horizontal-menu>li.nav-item:hover>ul.sub-menu,.horizontal-menu>li.nav-item>ul.sub-menu>li:hover>ul {
    display: block
}
</style>
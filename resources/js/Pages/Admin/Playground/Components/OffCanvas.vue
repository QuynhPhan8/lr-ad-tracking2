<script setup>
import { ref } from 'vue';
import GOffcanvas from '@/Components/GOffcanvas.vue';

const offcanvas = ref(null);

function openOffcanvas() {
    offcanvas.value.show();
}

</script>

<template>
    <h3 class="text-xl font-bold mb-4">Offcanvas</h3>
    <button type="button" class="button is-primary" @click="openOffcanvas">Open offcanvas</button>

    <GOffcanvas ref="offcanvas" extra-class="xl:w-1/3">
        <template #header>Offcanvas Header</template>
        <template #content>
            <div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos, nesciunt maxime? Dignissimos repudiandae accusamus harum assumenda sint corrupti ut culpa sequi aperiam ducimus. Nostrum eos fuga consequuntur eum neque? Minus.</div>
        </template>
    </GOffcanvas>
</template>
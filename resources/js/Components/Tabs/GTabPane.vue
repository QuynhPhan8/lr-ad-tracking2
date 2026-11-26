<script setup>
import { inject } from 'vue';

defineProps({
    id : {
        type: String,
        required: true,
    }
})

const { selectedTab } = inject('selectedTab');
</script>

<template>
    <Transition name="fade">
    <div :id="id" v-show="selectedTab == id" class="tab-pane" >
        <slot></slot>
    </div>
    </Transition>
</template>

<style>
    .fade-enter-active {
        transition: opacity 0.5s ease-out;
    }

    .fade-enter-from{
        opacity: 0;
    }

    .fade-leave-active {
        transition: none;
        opacity: 0;
    }
</style>
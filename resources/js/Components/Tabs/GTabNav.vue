<script setup>
import { inject, computed } from 'vue';

const props = defineProps({
    target: {
        type: String,
        default: ''
    }
});

const { selectedTab, updateSelectedTab } = inject('selectedTab');

const active = computed(() => {
    return props.target == selectedTab.value;
});

const navClasses = computed(() => {
    let classes = 'tab-nav-link -mb-0.5 py-2 px-4 block w-full rounded md:w-auto md:hover:text-primary-500 md:bg-transparent md:rounded-none focus:outline-none';

    if (!active.value) {
        classes += ' bg-primary-100';
    } else {
        classes += ' font-semibold text-white bg-primary-500 md:border-b-2 md:border-primary-500 md:text-primary-500';
    }

    return classes;
});

</script>

<template>
    <div class="tabs-nav__item" role="presentation" :class="{ 'active' : active }">
        <button type="button"
            role="tab"
            :aria-selected="active"
            class="tabs-nav__link"
            :class="{ 'active' : active }"
            @click="updateSelectedTab(target)">
            <slot></slot>
        </button>
    </div>
</template>


<script setup>
import { useSlots, ref, provide, computed } from 'vue';

const props = defineProps({
    navClass: String,
    contentClass: String,
    vertical: Boolean,
    navWidth: {
        type: String,
        default: 'sm',
    },
});

const slots = useSlots();
const tabPanes = ref(slots.nav().filter(tab => tab.props).map(tab => tab.props.target));

const selectedTab = ref(tabPanes.value[0]);

function updateSelectedTab(tab) {
    selectedTab.value = tab;
}

provide('selectedTab', { selectedTab, updateSelectedTab });

const navWidthClass = computed(() => {
    return props.vertical ? {
        'sm': 'basis-40',
        'md': 'basis-56',
        'lg': 'basis-72',
    }[props.navWidth.toString()] : '';
});

</script>

<template>
    <div class="tabs" :class="[ vertical ? 'is-vertical' : '' ]">
        <nav class="tabs-nav" :class="[navClass, navWidthClass]">
            <slot name="nav"></slot>
        </nav>
        <div class="tabs-content" :class="contentClass">
            <slot name="content" />
        </div>
    </div>
</template>
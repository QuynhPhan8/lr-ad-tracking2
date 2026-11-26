<script setup>
import { onMounted, ref, computed, useAttrs } from 'vue';
import { nanoid } from 'nanoid';

defineOptions({
    inheritAttrs: false
})

defineProps({
    modelValue: String,
});

defineEmits(['update:modelValue']);

const input = ref(null);
const attrs = useAttrs();

const swatches = ["#f44336", "#e91e63", "#9c27b0", "#673ab7", "#3f51b5", "#2196f3", "#03a9f4", "#00bcd4", "#009688", "#4caf50", "#8bc34a", "#cddc39", "#ffeb3b", "#ffc107", "#ff9800", "#ff5722", "#795548", "#9e9e9e", "#607d8b", "#ffffff", "#000000"];

const dataListId = computed(() => {
    let id = attrs.id ?? `color-${nanoid(8)}`;
    return id + '_list';
});

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        ref="input"
        type="color"
        class="form-color"
        :value="modelValue"
        v-bind="{ ...$attrs }"
        @input="$emit('update:modelValue', $event.target.value)"
        :list="dataListId"
    >
    <datalist :id="dataListId">
        <option v-for="item in swatches">{{ item }}</option>/>
    </datalist>
</template>

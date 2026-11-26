<script setup>
import { onMounted, ref, watch } from 'vue';
import { nanoid } from 'nanoid';
// Import javascript.
import Alwan from 'alwan';
// Import css.
import 'alwan/dist/css/alwan.min.css';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: String,
});

const emit = defineEmits(['update:modelValue']);

const input = ref(null);
const trigger = ref(null);
let alwan = null;

const swatches = ["#f44336", "#e91e63", "#9c27b0", "#673ab7", "#3f51b5", "#2196f3", "#03a9f4", "#00bcd4", "#009688", "#4caf50", "#8bc34a", "#cddc39", "#ffeb3b", "#ffc107", "#ff9800", "#ff5722", "#795548", "#9e9e9e", "#607d8b", "#ffffff", "#000000"];

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }

    alwan = new Alwan(trigger.value, {
        color: props.modelValue,
        format: 'hex',
        preset: false,
        swatches: swatches,
        parent: input.value.parentElement,
        toggleSwatches: true,
    });

    alwan.on('color', (e) => {
        input.value.value = e.hex;
        emit('update:modelValue', e.hex)
    });

    input.value.addEventListener('focus', () => {
        alwan.open();
    });
});

watch(() => props.modelValue, () => {
    alwan.setColor(props.modelValue);
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <div class="relative color-picker-wrapper">
        <input type="text"
            ref="input"
            readonly
            v-bind="{ ...$attrs }"
            class="pl-10 form-color"
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
        >
        <div class="form-input-icon is-prefix">
            <div class="color-trigger" ref="trigger"></div>
        </div>
    </div>
</template>
<style>
    .color-trigger {
        background-color: var(--color);
        height: 24px;
        width: 24px;
        border-radius: 4px;
        border: 1px solid #e0e0e0;
    }
    .alwan__swatches {
        padding: 8px;
        gap: 4px;
    }
    .alwan__swatch {
        margin: 0;
    }
</style>
<script setup>
import { onMounted, ref, computed, inject, useAttrs } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number],
    },
});

defineEmits(['update:modelValue']);

defineExpose({ focus: () => input.value.focus() });

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

</script>

<template>
    <textarea ref="input"
        :required="required"
        class="form-textarea"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
    ></textarea>
</template>


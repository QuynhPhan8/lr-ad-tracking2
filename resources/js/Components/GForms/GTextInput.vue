<script setup>
import { onMounted, ref, inject, useAttrs, computed } from 'vue';

defineOptions({
    inheritAttrs: false
})

defineProps({
    modelValue: [String, Number],
    hasAddon: Boolean,
});

defineEmits(['update:modelValue']);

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

defineExpose({ focus: () => input.value.focus() });

</script>

<template>
    <input v-if="! hasAddon"
        ref="input"
        class="form-input"
        :value="modelValue"
        v-bind="{ ...$attrs }"
        :required="required"
        @input="$emit('update:modelValue', $event.target.value)"
    >
    <div v-else class="relative input-group" :class="$attrs.class">
        <div class="input-addon" v-if="!! $slots.before">
            <slot name="before"></slot>
        </div>
        <input
            ref="input"
            class="form-input"
            :required="required"
            :value="modelValue"
            v-bind="{ ...$attrs, class: null }"
            @input="$emit('update:modelValue', $event.target.value)"
        >
        <div class="input-addon" v-if="!! $slots.after">
            <slot name="after"></slot>
        </div>
    </div>
</template>

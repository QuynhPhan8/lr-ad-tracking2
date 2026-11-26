<script setup>
import { onMounted, ref, inject, useAttrs, computed } from 'vue';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: [String, Number],
    hasAddon: Boolean,
    mode: {
        type: String,
        default: 'date'
    }
});

defineEmits(['update:modelValue']);

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const inputType = computed(() => {
    return props.mode === 'datetime' ? 'datetime-local' : props.mode;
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
        :type="inputType"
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
            :type="inputType"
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

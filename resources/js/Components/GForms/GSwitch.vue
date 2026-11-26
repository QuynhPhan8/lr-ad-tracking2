<script setup>
import { computed } from 'vue';
import { nanoid } from 'nanoid';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: {
        type: [String, Boolean, Number]
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    label: {
        type: String,
    },
    readonly: {
        type: Boolean,
        default: false
    },

});

const emit = defineEmits(['update:modelValue']);

const computedValue = computed({
    get() {
        return props.modelValue ?? false;
    },
    set(value) {
        emit("update:modelValue", value);
    },
});

</script>

<template>
    <div class="py-2 form-switch">
        <label class="inline-flex relative items-center cursor-pointer">
            <input :id="id" type="checkbox" v-bind="{ ...$attrs, class: null }" class="sr-only peer"
                v-model="computedValue" :disabled="readonly" />
            <div class="form-switch-toggler"></div>
            <span v-if="label" class="ml-3">{{ label }}</span>
        </label>
    </div>
</template>

<style scoped>
/* Nếu công tắc ở chế độ readonly, làm cho nó trông như chỉ xem */
input:disabled+.form-switch-toggler {
    background-color: #e0e0e0;
}

input:disabled+.form-switch-toggler:before {
    background-color: #3b82f6;
}
</style>
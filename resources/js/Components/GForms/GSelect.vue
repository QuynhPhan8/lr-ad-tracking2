<script setup>
import { computed, ref, useAttrs, inject } from 'vue';
import { nanoid } from 'nanoid';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: {
        type: [Array, String, Number],
        required: false,
        default: null,
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    placeholder: {
        type: String
    },

    placeholderValue: {
        type: [String, Number],
        default: '',
    },

    options: {
        type: Array
    },

    optionValue: {
        type: String,
        default: 'value',
    },

    optionLabel: {
        type: String,
        default: 'label'
    },

    creatable: {
        type: Boolean,
        default: false,
    }
});

const emit = defineEmits(['update:modelValue', 'change', 'create']);

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const select = ref(null);

const proxySelected = computed({
    get() {
        return props.modelValue ?? '';
    },

    set(val) {
        emit("update:modelValue", val);
    },
});

const onChange = () => {
    emit('change');
}

</script>

<template>
    <div class="flex space-x-1">
        <select
            :id="id"
            ref="select"
            v-bind="{ ...$attrs, class: null }"
            class="form-select"
            v-model="proxySelected"
            @change="onChange"
            :required="required"
        >
            <option v-if="placeholder" :value="placeholderValue">{{ placeholder }}</option>
            <option v-for="opt in options" :key="opt[optionValue]" :value="opt[optionValue]">{{ opt[optionLabel] }}</option>
        </select>
        <button v-if="creatable"
            class="button button-addon inline-flex items-center justify-center bg-white mt-1"
            :title="__('Tạo mới')"
            @click.prevent="$emit('create')"
        >
            <i class="bi bi-plus-lg text-lg"></i>
        </button>
    </div>
</template>
<script setup>
import { computed, useAttrs, inject } from 'vue';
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

    options: {
        type: Array,
    },

    optionListClass: {
        type: String,
        default: null
    },

    optionValue: {
        type: String,
        default: 'value',
    },

    optionLabel: {
        type: String,
        default: 'label'
    },

    disabledOptions: {
        type: Array,
        default: []
    }
});

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const emit = defineEmits(['update:modelValue']);

const computedValue = computed({
    get() {
        return props.modelValue;
    },
    set(value) {
        emit("update:modelValue", value);
    },
});

</script>

<template>
    <div class="mt-1" :class="[optionListClass ?? 'space-y-2']">
        <div v-for="(opt, index) in options" class="flex items-center space-x-3">
            <input type="radio"
                :id="id + '-' + index"
                :name="id"
                v-bind="{ ...$attrs, class: null }"
                class="form-radio"
                v-model="computedValue"
                :value="opt[optionValue]"
                :disabled="disabledOptions.includes(opt[optionValue])"
                :required="required"
                >
            <label class="ml-2 cursor-pointer" :for="id + '-' + index" v-if="opt[optionLabel]">{{ opt[optionLabel] }}</label>
        </div>
    </div>
</template>

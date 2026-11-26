<script setup>
import { computed, useAttrs } from 'vue';
import { nanoid } from 'nanoid';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: {
        type: [String, Boolean, Number, Array, Object]
    },

    /*---------- props for single checkbox ---------- */

    label: {
        type: String,
    },

    trueValue: {
        type: [Boolean, String, Number],
        default: true,
    },

    falseValue: {
        type: [Boolean, String, Number],
        default: false,
    },

    /*---------- props for multiple checkboxes ---------- */

    multiple: {
        type: Boolean,
        default: false,
    },

    bulkToggleable: {
        type: Boolean,
        default: false,
    },

    optionListClass: {
        type: String,
        default: null
    },

    options: {
        type: Array,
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

const emit = defineEmits(['update:modelValue']);

const attrs = useAttrs();

const computedValue = computed({
    get() {
        return props.modelValue;
    },
    set(value) {
        emit("update:modelValue", value);
    },
});

const inputId = computed(() => {
    return attrs.id ?? `input-${nanoid(8)}`;
});

const bulkToggleableText = computed(() => {
    return props.modelValue.length === props.options.length ?
        __('Bỏ chọn tất cả') :
        __('Chọn tất cả');
});

function toggleAll() {
    if (props.modelValue.length === props.options.length) {
        emit("update:modelValue", []);
    } else {
        let allValues = props.options.map(x => x[props.optionValue] ?? null);
        emit("update:modelValue", allValues);
    }
}

</script>

<template>
    <div v-if="!multiple" class="flex items-center py-2" :class="$attrs.class">
        <input type="checkbox"
            v-bind="{ ...$attrs, class: null, id: inputId }"
            class="form-checkbox"
            v-model="computedValue"
            :true-value="trueValue"
            :false-value="falseValue"
        >
        <label class="ml-2 cursor-pointer" :for="inputId" v-if="label">{{ label }}</label>
    </div>
    <div v-else class="py-2" :class="$attrs.class">
        <div v-if="bulkToggleable" class="mb-3">
            <a href="#" class="font-semibold" @click.prevent="toggleAll">{{ bulkToggleableText }}</a>
        </div>
        <div :class="[optionListClass ?? 'space-y-2']">
            <div v-for="(opt, index) in options" class="flex items-center" >
                <input type="checkbox"
                    v-bind="{ ...$attrs, class: null, id: inputId + '-' + index }"
                    class="form-checkbox"
                    v-model="computedValue"
                    :value="opt[optionValue]"
                    :disabled="disabledOptions.includes(opt[optionValue])"
                >
                <label class="ml-2 cursor-pointer" :for="inputId + '-' + index" v-if="opt[optionLabel]">{{ opt[optionLabel] }}</label>
            </div>
        </div>
    </div>
</template>


<script setup>
import { onMounted, ref, reactive, useAttrs, inject, computed, watch } from 'vue';
import { nanoid } from 'nanoid';
import { vMaska } from "maska/vue"

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: {
        type: [String, Number],
    },

    mask: {
        type: String,
        default: '###.###.###.###',
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    hasAddon: {
        type: Boolean
    },
});

defineEmits(['update:modelValue']);

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const input = ref(null);
const maskedValue = ref(new Intl.NumberFormat('vi').format(props.modelValue))
const unmaskedValue = ref()
const maskOption = reactive({
    mask: "#-#",
    eager: true,
    number: {
        locale: 'vi',
        fraction: 2,
    }
})

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

watch(() => props.modelValue, () => {
    maskedValue.value = new Intl.NumberFormat('vi').format(props.modelValue);
});

defineExpose({ focus: () => input.value.focus(), unmaskedValue });

</script>

<template>
    <input v-if="! hasAddon"
        ref="input"
        :id="id"
        v-bind="{ ...$attrs }"
        class="form-input"
        :required="required"
        v-maska:unmaskedValue.unmasked="maskOption"
        v-model="maskedValue"
        @input="$emit('update:modelValue', unmaskedValue)"
    />

    <div v-else class="relative input-group" :class="$attrs.class">
        <div class="input-addon" v-if="!! $slots.before">
            <slot name="before"></slot>
        </div>
        <input
            ref="input"
            :id="id"
            v-bind="{ ...$attrs, class: null }"
            class="form-input"
            :required="required"
            v-maska:unmaskedValue.unmasked="maskOption"
            v-model="maskedValue"
            @input="$emit('update:modelValue', unmaskedValue)"
        >
        <div class="input-addon" v-if="!! $slots.after">
            <slot name="after"></slot>
        </div>
    </div>
</template>
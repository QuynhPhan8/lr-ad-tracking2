<script setup>

import { ref, computed } from 'vue'

const props = defineProps({
    horizontal: {
        type: Boolean,
        default: false,
    },

    labelWidth: {
        type: String,
    },

    nativeValidate: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['submit']);

const form = ref(null);

const formStyle = computed(() => {
    let style = '';
    if (props.horizontal && props.labelWidth) {
        style += `--form-label-width: ${props.labelWidth}`;
    }
    return style;
});

//prevent submit on press Enter
function onKeyEnter()
{
    //return false;
}

function submitForm()
{
    if (props.nativeValidate) {
        emit('submit');
        return;
    }

    let pristine = new Pristine(form.value);

    if (pristine.validate()) {
        emit('submit');
        return;
    }

    let firstError = pristine.getErrors()[0];
    let input = firstError.input;
    input.focus();
}

</script>

<template>
    <form ref="form" @submit.prevent="submitForm"
        class="form" :class="{ 'form-horizontal' : horizontal }"
        :style="formStyle"
        :novalidate="!nativeValidate"
    >
        <slot></slot>
    </form>
</template>
<script setup>
import { computed, provide } from 'vue';

const props = defineProps({
    label: {
        type: String,
        default: ''
    },

    for: {
        type: String,
    },

    description: {
        type: String
    },

    error: {
        type: String,
        default: null
    },

    required: {
        type: Boolean,
        default: false,
    },
});

const hasError = computed(() => props.error != null && props.error.length > 0);

provide('required', props.required);

</script>

<template>
    <div class="form-group" :class="{'invalid' : hasError}">
        <label v-if="label && label.trim() != ''"
            class="block font-semibold text-gray-700"
            :for="for"
        >{{ label }} <span v-if="required" class="text-danger-500">*</span></label>
        <div class="form-control-wrapper grow">
            <slot></slot>
            <div v-if="description" class="mt-1 italic text-gray-600">{{ description }}</div>
            <div class=" mt-1 first-letter:uppercase text-red-600" v-if="hasError">
                {{ error }}
            </div>
        </div>
    </div>
</template>
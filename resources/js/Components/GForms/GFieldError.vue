<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    field: {
        type: String,
        default: null
    },

    form: {
        type: Object
    }
});

const errors = computed(() => {
    const formErrors = props.form.errors;
    let errors = [];
    if (formErrors) {
        for (const key in formErrors) {
            if (key === props.field) {
                errors.push(formErrors[key]);
            }
            if (key.startsWith(props.field + '.')) {
                errors.push(formErrors[key]);
            }
        }
    }
    return errors;
});

</script>

<template>
    <div v-for="error in errors" class=" mt-1 first-letter:uppercase text-red-600">
        {{ error }}
    </div>
</template>
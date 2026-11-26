<script setup>
import { ref, computed } from 'vue';
import GField from '@/Components/GForms/GField.vue';
import GCheckbox from '@/Components/GForms/GCheckbox.vue';
import GRadioBox from '@/Components/GForms/GRadioBox.vue';

const props = defineProps({
    form: Object,
})

const colors = ["#f44336", "#e91e63", "#9c27b0", "#673ab7", "#3f51b5", "#2196f3", "#03a9f4", "#00bcd4", "#009688", "#4caf50", "#8bc34a", "#cddc39", "#ffeb3b", "#ffc107", "#ff9800", "#ff5722", "#795548", "#9e9e9e", "#607d8b", "#ffffff", "#000000"];

const options = ref([1, 2, 3, 4, 5, 6, 7].map((x) => {
    return { label: 'Option ' + x, value: 'opt-' + x, };
}));

const customOptions = [1, 2, 3, 4, 5, 6, 7].map((x) => {
    return { name: 'Option ' + x, id: 'opt-' + x, };
});

</script>
<template>
    <GField label="Single checkbox" for="checkbox" required :error="form.errors.checkbox">
        <GCheckbox id="checkbox" label="Check this box?" v-model="form.checkbox" />
    </GField>

    <GField label="Multi checkbox" required>
        <GCheckbox id="multi_checkbox" multiple bulk-toggleable :options="options"
            option-list-class="grid lg:grid-cols-2 gap-2" v-model="form.multi_checkbox" />
    </GField>

    <GField label="Multi checkbox 2" required>
        <GCheckbox id="multi_checkbox_custom" multiple bulk-toggleable :options="customOptions" option-label="name"
            option-value="id" option-list-class="flex flex-wrap gap-3" v-model="form.multi_checkbox_custom" />
    </GField>

    <GField label="Radio" required>
        <GRadioBox id="radio" :options="options" option-list-class="grid lg:grid-cols-2 gap-2"
            v-model="form.radio" />
    </GField>

    <GField label="Radio custom" required>
        <GRadioBox id="radio_custom" :options="customOptions" option-label="name" option-value="id"
            option-list-class="flex flex-wrap gap-3" v-model="form.radio_custom" />
    </GField>
</template>
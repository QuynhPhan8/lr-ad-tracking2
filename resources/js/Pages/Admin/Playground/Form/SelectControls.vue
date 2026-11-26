<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import GField from '@/Components/GForms/GField.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GDialog from '@/Components/GDialog.vue';
import GForm from '@/Components/GForms/GForm.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GBadge from '@/Components/GBadge.vue';

import Multiselect from '@vueform/multiselect'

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

const htmlOptions = [1, 2, 3, 4, 5, 6, 7].map((x) => {
    return {
        html: '<span class="badge" style="color:' + colors[(x-1) * 2] + '">Option ' + x + '</span>',
        label: 'Option ' + x,
        value: 'opt-' + x,
    };
});

const htmlOptions2 = [1, 2, 3, 4, 5, 6, 7].map((x) => {
    return {
        label: '<span class="badge" style="color:' + colors[(x-1) * 2] + '">Option ' + x + '</span>',
        value: 'opt-' + x,
    };
});

const badgeOptions = [1, 2, 3, 4, 5, 6, 7].map((x) => {
    return {
        color: colors[(x-1) * 2],
        label: 'Option ' + x,
        value: 'opt-' + x,
    };
});

const autocompleteOptions = ref([]);

const createDialog = ref(null);
const formCreateOption = useForm({
    label: '',
    value: '',
});

function openCreateModal() {
    createDialog.value.showModal();
}

function createNewOption() {
    options.value.push(formCreateOption.data());
    formCreateOption.reset();
    createDialog.value.close();
}

</script>

<style src="@vueform/multiselect/themes/default.css"></style>

<template>

    <GField label="Select" required>
        <GSelect id="select" v-model="form.select" :options="options" placeholder="-- Chọn 1 lựa chọn --"
            :placeholder-value="''">
        </GSelect>
    </GField>
    <GField label="Select creatable" required>
        <GSelect id="select_creatable" v-model="form.select_creatable" creatable @create="openCreateModal"
            :options="options" placeholder="-- Chọn 1 lựa chọn --">
        </GSelect>
    </GField>

    <GField label="Select 2" required>
        <GSelect2 id="select2" v-model="form.select2" :options="options" placeholder="-- Chọn 1 lựa chọn --">
        </GSelect2>
    </GField>

    <GField label="Select 2 HTML" required>
        <GSelect2 id="select2_html" v-model="form.select2_html" :options="htmlOptions" placeholder="-- Chọn 1 lựa chọn --">
            <template #option="option">
                <span v-html="option.html"></span>
            </template>
            <template #selected-option="option">
                <span v-html="option.html"></span>
            </template>
        </GSelect2>
    </GField>

    <GField label="Select 2 HTML" required>
        <GSelect2 id="select2_html2" v-model="form.select2_html2" :options="htmlOptions2" html-label
            placeholder="-- Chọn 1 lựa chọn --">
        </GSelect2>
    </GField>

    <GField label="Select 2 badge" required>
        <GSelect2 id="select2_badge" v-model="form.select2_badge" :options="badgeOptions" placeholder="-- Chọn 1 lựa chọn --">
            <template #option="option">
                <GBadge :color="option.color">{{ option.label }}</GBadge>
            </template>
            <template #selected-option="option">
                <GBadge :color="option.color">{{ option.label }}</GBadge>
            </template>
        </GSelect2>
    </GField>

    <GField label="Select 2 badge 2" required>
        <GSelect2 id="select2_badge2" v-model="form.select2_badge2"
            :options="badgeOptions" badge-label
            placeholder="-- Chọn 1 lựa chọn --"
        >
        </GSelect2>
    </GField>

    <GField label="Select 2 Multiple" required>
        <GSelect2 id="select2_multiple" v-model="form.select2_multiple" :options="options" multiple
            placeholder="-- Chọn 1 lựa chọn --">
        </GSelect2>
    </GField>

    <GField label="Select 2 Autocomplete" required>
        <GSelect2 id="select2_autocomplete" v-model="form.select2_autocomplete" :options="autocompleteOptions" multiple
            placeholder="-- Chọn 1 lựa chọn --" autocomplete :search-url="route('admin.form.autocomplete')">
        </GSelect2>
    </GField>

    <GField label="Select 2 creatable" required>
        <GSelect2 id="select2_creatable" v-model="form.select2_creatable" :options="options" creatable
            @create="openCreateModal" placeholder="-- Chọn 1 lựa chọn --">
        </GSelect2>
    </GField>

    <GDialog ref="createDialog" max-width="md">
        <template #title>Create new option</template>
        <template #content>
            <GForm id="form-create-option" @submit="createNewOption">
                <GField label="Label" for="create_label" required>
                    <GTextInput id="create_label" v-model="formCreateOption.label" />
                </GField>

                <GField label="Value" for="create_value" required>
                    <GTextInput id="create_value" v-model="formCreateOption.value" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <div class="space-x-2">
                <button type="submit" form="form-create-option" class="button is-primary">Submit</button>
                <button type="button" class="button" @click="createDialog.close()">Close</button>
            </div>
        </template>
    </GDialog>
</template>
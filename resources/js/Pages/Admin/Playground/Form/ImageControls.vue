<script setup>
import { ref, computed } from 'vue';
import GField from '@/Components/GForms/GField.vue';
import GImagePicker from '@/Components/GForms/GImagePicker.vue';
import GFilePicker from '@/Components/GForms/GFilePicker.vue';
import GImageUpload from '@/Components/GForms/GImageUpload.vue';
import GFileInput from '@/Components/GForms/GFileInput.vue';

const props = defineProps({
    form: Object,
})

</script>

<template>
    <GField label="Image picker">
        <GImagePicker v-model="form.image_picker" />
    </GField>

    <GField label="File picker">
        <GFilePicker v-model="form.file_picker" />
    </GField>

    <GField label="Upload image">
        <GImageUpload v-model="form.image_upload" />
    </GField>

    <GField label="File input">
        <GFileInput  v-model="form.file_upload" />
    </GField>
</template>
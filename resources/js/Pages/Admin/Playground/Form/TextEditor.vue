<script setup>
import { ref, computed } from 'vue';

import GField from '@/Components/GForms/GField.vue';
import GTextarea from '@/Components/GForms/GTextarea.vue';
import GTextEditor from '@/Components/GForms/GTextEditor.vue';


const props = defineProps({
    form: Object,
})
</script>

<template>
    <GField label="Textarea" for="textarea" required :error="form.errors.textarea">
        <GTextarea id="textarea" placeholder="Textarea" v-model="form.textarea" />
    </GField>

    <GField label="Tinymce" for="tinymce" required :error="form.errors.tinymce">
        <GTextEditor id="tinymce" placeholder="Tinymce" v-model="form.tinymce" />
    </GField>
</template>
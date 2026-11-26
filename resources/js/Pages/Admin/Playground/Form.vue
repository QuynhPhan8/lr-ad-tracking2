<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

import AppLayout from '@/Layouts/AdminLayout.vue';
import GForm from '@/Components/GForms/GForm.vue';
import General from './Form/General.vue';
import CheckRadio from './Form/CheckRadio.vue';
import SelectControls from './Form/SelectControls.vue';
import TextEditor from './Form/TextEditor.vue';
import ImageControls from './Form/ImageControls.vue';

import { GTabs, GTabNav, GTabPane } from '@/Components/Tabs/tabs';

const title = "Demo form page";

const form = useForm({
    first_name: '',
    last_name: '',
    switch: '',
    amount: -9000.57,
    email: '',
    phone: '',
    date: '',
    month: '',
    time: '',
    datetime: '',
    color: '#db2777',
    bg_color: '#0d9488',
    checkbox: null,
    multi_checkbox: [],
    multi_checkbox_custom: [],

    select: '',
    select_creatable: null,
    select2: null,
    select2_multiple: [],
    select2_html: null,
    select2_html2: null,
    select2_badge: null,
    select2_badge2: null,
    select2_autocomplete: [],
    select2_creatable: null,

    radio: null,
    radio_custom: null,
    textarea: null,
    tinymce: null,
    image_picker: null,
    image_upload: null,
    file_upload: null,
    file_picker: null,
});

// form.setError('first_name', 'Trường tên không được để trống.');

</script>

<template>
    <AppLayout :title="title">
        <div class="grid lg:grid-cols-2 gap-3">
            <GCard>
                <template #title>Form Demo</template>
                <GForm>
                    <GTabs>
                        <template #nav>
                            <GTabNav target="tab-general">Cơ bản</GTabNav>
                            <GTabNav target="tab-select">Select</GTabNav>
                            <GTabNav target="tab-check">Checkbox</GTabNav>
                            <GTabNav target="tab-editor">Text editor</GTabNav>
                            <GTabNav target="tab-images">Images</GTabNav>
                        </template>
                        <template #content>
                            <GTabPane id="tab-general" class="space-y-4" active>
                                <General :form="form" />
                            </GTabPane>
                            <GTabPane id="tab-check" class="space-y-4">
                                <CheckRadio :form="form" />
                            </GTabPane>
                            <GTabPane id="tab-select" class="space-y-4">
                                <SelectControls :form="form" />
                            </GTabPane>
                            <GTabPane id="tab-editor" class="space-y-4">
                                <TextEditor :form="form" />
                            </GTabPane>
                            <GTabPane id="tab-images" class="space-y-4">
                                <ImageControls :form="form" />
                            </GTabPane>
                        </template>
                    </GTabs>

                    <div class="mt-6">
                        <button type="submit" class="button is-primary">Submit</button>
                    </div>
                </GForm>
            </GCard>

            <GCard>
                <template #title>Form Data</template>
                <pre>{{ form }}</pre>
            </GCard>
        </div>

    </AppLayout>
</template>

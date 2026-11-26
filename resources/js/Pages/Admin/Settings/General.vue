<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AdminLayout.vue';
import { useForm } from '@inertiajs/vue3';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GImagePicker from '@/Components/GForms/GImagePicker.vue';

const props = defineProps([
    'siteName',
    'siteLogo',
    'siteLogoMobile',
    'siteIcon',
]);

const title = __('Cấu hình');

const form = useForm({
    siteName: props.siteName,
    siteLogo: props.siteLogo,
    siteLogoMobile: props.siteLogoMobile,
    siteIcon: props.siteIcon,
});

function submit() {
    form.put(route('admin.settings.update'));
}

</script>

<template>
    <AppLayout :title="title">
        <GCard class="max-w-xl">
            <GForm @submit="submit" id="form-settings">
                <!-- Site name -->
                <GField :label="__('Tên website')" for="site-name">
                    <GTextInput id="site-name" v-model="form.siteName" />
                </GField>

                <!-- Logo -->
                <GField :label="__('Logo')" for="site-logo">
                    <GImagePicker id="site-logo" v-model="form.siteLogo" :photo-url="form.siteLogo" preview-width="50px" />
                </GField>

                <!-- Logo mobile -->
                <GField :label="__('Logo mobile')" for="site-logo-mobile">
                    <GImagePicker id="site-logo-mobile"
                        v-model="form.siteLogoMobile"
                        :photo-url="form.siteLogoMobile"
                        preview-width="50px"
                    />
                </GField>

                <!-- Favicon -->
                <GField :label="__('Favicon')" for="site-icon">
                    <GImagePicker id="site-icon"
                        v-model="form.siteIcon"
                        :photo-url="form.siteIcon"
                        preview-width="32px"
                    />
                </GField>

                <button type="submit" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại') }}</button>
            </GForm>
        </GCard>
    </AppLayout>
</template>
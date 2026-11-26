<script setup>

import AppLayout from '@/Layouts/AdminLayout.vue';
import { useForm } from '@inertiajs/vue3';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GPasswordInput from '@/Components/GForms/GPasswordInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GFullnameInput from '@/Components/GForms/GFullnameInput.vue';

const props = defineProps(['roles']);

const title = __('Tạo tài khoản mới');
const breadcrumb = [
    { title: __('Quản lý tài khoản'), url: route('admin.users.index') },
    { title: title }
];

const form = useForm({
    name: null,
    username: null,
    email: null,
    password: null,
    password_confirmation : null,
    roles: [],
});

const submit = () => {
    form.post(route('admin.users.store'));
}

</script>
<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="max-w-3xl mx-auto">
        <GCard>
            <template #title>{{ __('Thông tin tài khoản') }}</template>

            <GForm class="space-y-3" @submit="submit">

                <GField :label="__('Tên đăng nhập')" for="username" :error="form.errors.username" required>
                    <GTextInput id="username" v-model="form.username" />
                </GField>

                <GField :label="__('Họ tên')" for="name" :error="form.errors.name" required>
                    <GTextInput id="name" v-model="form.name" />
                </GField>

                <GField label="Email" for="email" :error="form.errors.email" required>
                    <GTextInput type="email" id="email" v-model="form.email" />
                </GField>

                <GField :label="__('Mật khẩu')" for="password" :error="form.errors.password" required>
                    <GPasswordInput id="password" v-model="form.password" />
                </GField>

                <GField :label="__('Xác nhận mật khẩu')" for="password_confirmation" :error="form.errors.password_confirmation" required>
                    <GPasswordInput id="password_confirmation" v-model="form.password_confirmation" />
                </GField>

                <GField :label="__('Nhóm tài khoản')" :error="form.errors.roles">
                    <GSelect2 id="roles" v-model="form.roles" :options="roles" multiple />
                </GField>

                <button type="submit" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại') }}</button>

            </GForm>
        </GCard>
    </AppLayout>
</template>
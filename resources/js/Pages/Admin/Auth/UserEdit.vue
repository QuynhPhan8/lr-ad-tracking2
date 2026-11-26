<script setup>

import AppLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GFieldError from '@/Components/GForms/GFieldError.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GPasswordInput from '@/Components/GForms/GPasswordInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GFullnameInput from '@/Components/GForms/GFullnameInput.vue';
import { GTabs, GTabNav, GTabPane } from '@/Components/Tabs/tabs';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import ForceDeleteAction from '@/Components/Actions/ForceDeleteAction.vue';
import RestoreAction from '@/Components/Actions/RestoreAction.vue';
import UserInfo from './Partials/UserInfo.vue';

const props = defineProps(['userData', 'roles', 'can',]);

const title = __('Chỉnh sửa tài khoản');
const breadcrumb = [
    { title: __('Quản lý tài khoản'), url: route('admin.users.index') },
    { title: title }
];

const form = useForm({
    name: props.userData.name,
    username: props.userData.username,
    email: props.userData.email,
    roles: props.userData.roles,
});

const formPassword = useForm({
    password: null,
    password_confirmation: null,
});

const submit = () => {
    form.put(route('admin.users.update', props.userData.id));
}

const submitChangePassword = () => {
    formPassword.put(route('admin.user-password.update', props.userData.id), {
        onSuccess: () => formPassword.reset()
    });
}

async function activateUser() {
    let isActive = props.userData.active;

    const dialog = new ConfirmDialog({
        questionText: __('Bạn có chắc muốn thay đổi trạng thái của tài khoản <b>:name</b>?', { name: props.userData.name }),
        questionTitle: props.userData.active ? __('Đóng tài khoản') : __('Mở tài khoản')
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        let method = isActive ? 'delete' : 'post';
        let url = isActive ?
            route('admin.active-user.destroy', props.userData.id) :
            route('admin.active-user.store');
        let data = isActive ? null : { id: props.userData.id };

        axios({
            method: method,
            url: url,
            data: data
        }).then((res) => {
            props.userData.active = !isActive;
            ToastSuccess(res.data.message);
        })
        .catch(function (error) {
            ToastError(error.response.data.message);
        });
    }
}

</script>

<template>

    <AppLayout :title="title" :breadcrumb="breadcrumb">
        <div class="md:flex space-y-4 md:space-x-5 md:space-y-0">
            <!-- user info -->
            <div class="md:w-1/2 md:min-w-96 2xl:w-1/3 shrink-0">
                <GCard class="">
                    <UserInfo :user="userData" />
                </GCard>
            </div> <!-- /col info -->

            <!-- user form -->
            <div class="grow">
                <GCard class="">
                    <GTabs>
                        <template #nav>
                            <GTabNav target="tab-info" >{{ __('Thông tin tài khoản') }}</GTabNav>
                            <GTabNav v-if="can.update_password && !userData.is_deleted" target="tab-password">{{ __('Mật khẩu') }}</GTabNav>
                        </template>
                        <template #content>
                            <GTabPane id="tab-info" class="md:max-w-md" active>
                                <GForm @submit="submit">

                                    <GField :label="__('Tên đăng nhập')" for="username" :error="form.errors.username" required>
                                        <GTextInput id="username" v-model="form.username" />
                                    </GField>

                                    <GField :label="__('Họ tên')" for="name" :error="form.errors.name" required>
                                        <GTextInput id="name" v-model="form.name" />
                                    </GField>

                                    <GField label="Email" for="email" :error="form.errors.email" required>
                                        <GTextInput type="email" id="email" v-model="form.email" />
                                    </GField>

                                    <GField :label="__('Nhóm tài khoản')" :error="form.errors.roles">
                                        <GSelect2 id="roles" v-model="form.roles" :options="roles" multiple />
                                        <GFieldError :form="form" field="roles" />
                                    </GField>

                                    <div class="space-x-2">
                                        <button type="submit" v-if="can.update && !userData.is_deleted" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại') }}</button>

                                        <button
                                            v-if="can.lock && !userData.is_deleted"
                                            type="button"
                                            class="button is-plain"
                                            :class="userData.active ? 'is-warning' : 'is-success'"
                                            :disabled="form.processing"
                                            @click="activateUser"
                                        >
                                            {{ userData.active ? __('Đóng tài khoản') : __('Mở tài khoản') }}
                                        </button>

                                        <DeleteAction v-if="can.delete && !userData.is_deleted"
                                            class="is-plain"
                                            :confirm-title="__('tài khoản')"
                                            :action-url="route('admin.users.destroy', userData.id)"
                                            :disabled="form.processing"
                                        />
                                        <RestoreAction v-if="can.restore && userData.is_deleted"
                                            class="is-plain"
                                            :confirm-title="__('tài khoản')"
                                            :action-url="route('admin.users.restore', userData.id)"
                                            :disabled="form.processing"
                                        />
                                        <ForceDeleteAction v-if="can.delete && userData.is_deleted"
                                            class="is-plain"
                                            :confirm-title="__('tài khoản')"
                                            :action-url="route('admin.users.destroy', userData.id)"
                                            :disabled="form.processing"
                                        />
                                    </div>
                                </GForm>
                            </GTabPane>

                            <GTabPane id="tab-password" class="md:max-w-md" v-if="can.update_password && !userData.is_deleted">
                                <GForm @submit="submitChangePassword">
                                    <GField :label="__('Mật khẩu')" for="password" :error="formPassword.errors.password" required>
                                        <GPasswordInput id="password" v-model="formPassword.password" required />
                                    </GField>

                                    <GField :label="__('Xác nhận mật khẩu')" for="password_confirmation" :error="formPassword.errors.password_confirmation" required>
                                        <GPasswordInput id="password_confirmation" v-model="formPassword.password_confirmation" required />
                                    </GField>

                                    <div>
                                        <button type="submit" :disabled="formPassword.processing" class="button is-primary">{{ __('Lưu lại') }}</button>
                                    </div>
                                </GForm>
                            </GTabPane>
                        </template>
                    </GTabs>

                </GCard>
            </div> <!-- /col tabs -->
        </div> <!-- /row -->

    </AppLayout>
</template>
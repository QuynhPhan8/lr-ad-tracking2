<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    thongTinCaNhan: {
        type: Object,
    }
});
const user = usePage().props.auth.user;
const userInfo = usePage().props.thongTinCaNhan;

const form = useForm({
    username: user.username,
    name: user.name,
    email: user.email,
    so_dien_thoai: userInfo?.so_dien_thoai,
    dia_chi: userInfo?.dia_chi,
    id_thong_tin: userInfo?.id,
    is_nhan_vien: userInfo?.id ? true : false,
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Information') }}</h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __("Update your account's profile information and email address.") }}
            </p>
        </header>
        <form @submit.prevent="form.patch(route('profile.update'))" class="mt-6 space-y-6">
            <div>
                <InputLabel for="username" :value="__('Tên đăng nhập')" />
                <TextInput id="username" type="text" class="mt-1 block w-full" v-model="form.username" required
                    autofocus autocomplete="name" readonly />
                <InputError class="mt-2" :message="form.errors.username" />
            </div>

            <div>
                <InputLabel for="name" :value="__('Họ tên')" />

                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Email" />

                <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required
                    autocomplete="username" />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>
            <div v-if="userInfo">
                <div>
                    <InputLabel for="so_dien_thoai" :value="__('Số điện thoại')" />

                    <TextInput id="so_dien_thoai" type="text" class="mt-1 block w-full" v-model="form.so_dien_thoai" />
                </div>

                <div>
                    <InputLabel for="dia_chi" :value="__('Địa chỉ')" />

                    <textarea id="dia_chi" type="text" class="mt-1 block w-full" v-model="form.dia_chi"></textarea>
                </div>
            </div>


            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="text-sm mt-2 text-gray-800">
                    {{ __('Your email address is unverified.') }}
                    <Link :href="route('verification.send')" method="post" as="button"
                        class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Click here to re-send the verification email.') }}
                    </Link>
                </p>

                <div v-show="status === 'verification-link-sent'" class="mt-2 font-medium text-sm text-green-600">
                    {{ __('A new verification link has been sent to your email address.') }}
                </div>
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">{{ __('Save') }}</PrimaryButton>

                <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                    <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">{{ __('Saved.') }}</p>
                </Transition>
            </div>
        </form>
    </section>
</template>

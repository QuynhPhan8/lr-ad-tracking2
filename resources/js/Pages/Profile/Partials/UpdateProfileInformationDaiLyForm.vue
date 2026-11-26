<script setup>
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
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
    thongTinDaiLy:{
        type: Object,
    },
    adminIds:{
        type: Object,
    }
});
const user = usePage().props.auth.user;
const userInfo = usePage().props.thongTinDaiLy;
const adminList = usePage().props.adminIds;

const form = useForm({
    username: user.username,
    name: user.name,
    email: user.email,
    phone: userInfo.phone,
    dia_chi: userInfo.dia_chi,
    ten_nguoi_dai_dien: userInfo.ten_nguoi_dai_dien,
    nguoi_gioi_thieu_id: userInfo.nguoi_gioi_thieu_id,
    id_thong_tin: userInfo.id,
    is_dai_ly: true,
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
                <TextInput
                    id="username"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.username"
                    required
                    autofocus
                    autocomplete="name"
                    readonly
                />
                <InputError class="mt-2" :message="form.errors.username" />
            </div>

            <div>
                <InputLabel for="name" :value="__('Tên đại lý')" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>
            <div>
                <InputLabel for="ten_nguoi_dai_dien" :value="__('Tên người đại diện')" />

                <TextInput
                    id="ten_nguoi_dai_dien"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.ten_nguoi_dai_dien"
                    required
                />

                <InputError class="mt-2" :message="form.errors.ten_nguoi_dai_dien" />
            </div>

            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>
            <div>
                <InputLabel for="phone" :value="__('Số điện thoại')" />

                <TextInput
                    id="phone"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.phone"
                />
            </div>

            <div>
                <InputLabel for="dia_chi" :value="__('Địa chỉ')" />

                <textarea
                    id="dia_chi"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.dia_chi"
                ></textarea>
            </div>

            <div>
                <InputLabel for="nguoi_gioi_thieu_id" :value="__('Người giới thiệu (nhân viên bán hàng)')" />

                <GSelect2
                    id="nguoi_gioi_thieu_id"
                    class="mt-1 block w-full"
                    v-model="form.nguoi_gioi_thieu_id"
                    :options="adminList"
                ></GSelect2>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="text-sm mt-2 text-gray-800">
                    {{ __('Your email address is unverified.') }}
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        {{ __('Click here to re-send the verification email.') }}
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 font-medium text-sm text-green-600"
                >
                    {{ __('A new verification link has been sent to your email address.') }}
                </div>
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">{{ __('Save') }}</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">{{ __('Saved.') }}</p>
                </Transition>
            </div>
        </form>
    </section>
</template>

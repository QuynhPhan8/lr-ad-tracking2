<script setup>
import { ref, computed } from 'vue';
import GDivider from '@/Components/GDivider.vue';
import GBadge from '@/Components/GBadge.vue';
import GImageUpload from '@/Components/GForms/GImageUpload.vue';

const props = defineProps({
    user: Object,
});

function verifyEmail(user)
{
    axios({
        method: 'post',
        url: route('admin.users.verify-email', user.id),
    }).then((res) => {
        user.verified = !user.verified;
        ToastSuccess(res.data.message);
    })
    .catch(function (error) {
        ToastError(error.response.data.message);
    })
    .finally(function () {
        mainTable.value.setLoadingState(false);
    });
}

</script>

<template>
    <div class="alert is-danger mb-3" v-if="user.deleted_at != null" type="danger">
        <i class='bi bi-trash mr-2'></i> {{ __('Tài khoản này đã bị xóa.') }}
    </div>

    <div class="alert is-warning mb-3" v-if="user.active == 0" type="warning">
        <i class='bi bi-person-x-fill mr-2'></i> {{ __('Tài khoản này đã ngừng hoạt động.') }}
    </div>

    <div class="md:flex space-y-4 md:space-y-0 md:space-x-4">
        <div class="shrink-0">
            <span v-if="user.active"><GBadge color="success">{{ __('Đang hoạt động') }}</GBadge></span>
            <span v-else><GBadge color="success">{{ __('Không hoạt động') }}</GBadge></span>

            <GImageUpload class="mt-3" :photo-path="user.profile_photo_path"
                :photo-url="user.profile_photo_url"
                :save-url="route('profile-photo.store', user.id)"
                :delete-url="route('profile-photo.destroy', user.id)"
            />

        </div>

        <div class="md:grow">
            <h2 class="text-center md:text-left"><span class="font-medium text-lg">{{ user.name }}</span> <span>({{ user.username }})</span></h2>
            <div class="text-center md:text-left text-indigo-500 mb-3">{{ user.role_names }}</div>
            <div class="space-y-2 text-gray-600">
                <div class=""><i class="bi bi-envelope text-gray-400 mr-1"></i>{{ user.email }}</div>
                <div><i class="bi bi-calendar-check text-gray-400 mr-1"></i>{{ __('Đăng ký ngày') }} <b>{{ user.created_at }}</b></div>
                <button class="button is-secondary" @click.prevent="verifyEmail(user)" v-if="!user.verified"> {{ __('Xác thực email') }}</button>
            </div>
        </div>
    </div>
    <template v-if="user.last_login_at">
        <GDivider />
        <div class="flex justify-end">
            <div>
                <svg class="w-8 h-8 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"></path></svg>
            </div>
            <div class="ms-3">
                <div class="text-gray-600">{{ __('Đăng nhập lần cuối') }} <b>{{ user.last_login_at }}</b></div>
                <div class="text-gray-500">{{ user.last_login_ip }}</div>
            </div>
        </div>
    </template>
</template>
<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import GImageUpload from '@/Components/GForms/GImageUpload.vue';

const user = ref(usePage().props.auth.user);

</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">{{ __('Hình đại diện') }}</h2>
            <p class="mt-1 text-gray-600">
                {{ __("Cập nhật hình đại diện của bạn.") }}
            </p>
        </header>
        <div class="mt-6 space-y-6">
            <GImageUpload :photo-path="user.profile_photo_path"
                :photo-url="user.profile_photo_url"
                :save-url="route('profile-photo.store')"
                :delete-url="route('profile-photo.destroy')"
            />
        </div>
    </section>
</template>
<script setup>
import { router } from '@inertiajs/vue3';
import GDropdown from '@/Components/GDropdown.vue';
import GDropdownLink from '@/Components/GDropdownLink.vue';
import LanguageSwitcher from './LanguageSwitcher.vue';

defineProps({
    home: {
        type: String,
        default: 'dashboard'
    }
});

const logout = () => {
    router.post(route('logout'));
};

</script>
<template>
	<header id="header" class="bg-white border-b border-gray-100 sticky top-0 shadow-md">

		<div class="mx-auto px-4">
			<div class="flex justify-between h-16">
				<div class="flex justify-between">
                    <!-- Hamburger -->
					<div class="mr-4 flex items-center">
						<button class="toggle-sidebar-btn inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/></svg>
						</button>
					</div>
				</div>

				<div class="flex items-center sm:ml-6 ml-auto space-x-3">
                    <a class="flex items-center text-gray-700" :href="route('frontend.index')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house w-4 h-4 mr-2" viewBox="0 0 16 16"> <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/> </svg> {{ __('Trang chủ') }}
                    </a>

                    <a class="flex items-center text-gray-700" v-if="$page.props.auth.user.canAccessAdmin" :href="route('admin.index')">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg> Admin
                    </a>

					<!-- Settings Dropdown -->
                    <div class="ml-3 relative" v-if="$page.props.auth.user">
                        <GDropdown align="right">
                            <template #trigger>
                                <span v-if="$page.props.jetstream?.managesProfilePhotos" class="flex items-center font-semibold">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        :src="$page.props.auth.user.profile_photo_url"
                                        :alt="$page.props.auth.user.name">
                                    <span class="ml-2">{{ $page.props.auth.user.name }}</span>
                                </span>

                                <span v-else class="inline-flex rounded-md">
                                    <i class="bi bi-person-circle mr-1"></i> <span class="hidden md:inline-block">{{ $page.props.auth.user.name }}</span>
                                </span>
                            </template>

                            <template #content>
                                <GDropdownLink :href="route('profile.edit')">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg> {{ __('Trang cá nhân') }}
                                </GDropdownLink>

                                <GDropdownLink v-if="$page.props.jetstream?.hasApiFeatures" :href="route('api-tokens.index')">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" /></svg> API Tokens
                                </GDropdownLink>

                                <div class="border-t border-gray-100" />

                                <!-- Authentication -->
                                <form method="POST" :action="route('logout')">
                                    <input type="hidden" name="_token" :value="$page.props.csrf_token" />

                                    <GDropdownLink as="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg> {{ __('Đăng xuất') }}
                                    </GDropdownLink>
                                </form>
                            </template>
                        </GDropdown>
                    </div>

                    <a v-else :href="route('login')">{{ __("Đăng nhập") }}</a>

                    <div class="ml-3 relative">
                        <LanguageSwitcher v-if="$page.props.locales.length > 1" />
                    </div>

				</div>

			</div>
		</div>
	</header>

</template>
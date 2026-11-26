<script setup>
import GDropdownLink from '@/Components/GDropdownLink.vue';
import GDropdownDivider from '@/Components/GDropdownDivider.vue';
import GDropdown from '@/Components/GDropdown.vue';

</script>

<template>
    <div>
        <h3 class="text-lg font-bold my-3">Dropdown css only</h3>
        <GDropdown align="left" class="inline-block" trigger-class="button">
            <template #trigger>Dropdown</template>
            <template #content>
                <GDropdownLink :href="route('profile.edit')">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg> {{ __('Trang cá nhân') }}
                </GDropdownLink>

                <GDropdownDivider />

                <!-- Authentication -->
                <form method="POST" :action="route('logout')">
                    <input type="hidden" name="_token" :value="$page.props.csrf_token" />

                    <GDropdownLink as="button">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg> {{ __('Đăng xuất') }}
                    </GDropdownLink>
                </form>
            </template>
        </GDropdown>

        <h4 class="block font-bold text-lg my-3">Dropdown right</h4>

        <GDropdown align="right" class="inline-block">
            <template #trigger><i class="bi bi-filter-right"></i> Dropdown right</template>
            <template #content>
                <GDropdownLink :href="route('profile.edit')">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg> {{ __('Trang cá nhân') }}
                </GDropdownLink>

                <GDropdownDivider />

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
</template>

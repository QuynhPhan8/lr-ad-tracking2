<script setup>
import GDropdown from '@/Components/GDropdown.vue';
import GDropdownLink from '@/Components/GDropdownLink.vue';

const setLocale = (locale) => {
    lang.setLocale(locale);
    let h = document.querySelector('html');
    h.setAttribute('lang', locale);
}
</script>

<template>
    <GDropdown align="right">
        <template #trigger>
            <img class="w-6" :src="asset_path('img/flags/' + $page.props.locale + '.png')" />
        </template>

        <template #content>

            <GDropdownLink v-for="(item, index) in $page.props.locales" :key="index"
                :href="route('language', item.name)"
                @click="setLocale(item.name)"
            >
                <div class="flex items-center">
                    <img class="w-6 inline-block" :src="asset_path('img/flags/' + item.name + '.png')" />
                    <span class="ml-3">{{ item.label }}</span>
                </div>
            </GDropdownLink>

        </template>
    </GDropdown>

</template>


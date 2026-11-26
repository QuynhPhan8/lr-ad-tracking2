<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: Number,
    home: String,
});

const title = computed(() => {
    return {
        503: '503: Service Unavailable',
        500: '500: Server Error',
        404: '404: Page Not Found',
        403: '403: Forbidden',
    }[props.status]
});

const description = computed(() => {
    return {
        503: 'Sorry, we are doing some maintenance. Please check back soon.',
        500: 'Whoops, something went wrong on our servers.',
        404: 'Sorry, the page you are looking for could not be found.',
        403: 'Sorry, you are forbidden from accessing this page.',
    }[props.status]
});

</script>

<template>
    <Head :title="title" />

    <div class="h-screen w-screen flex items-center justify-center">
        <div class="flex flex-col items-center">
            <h1 class="font-bold text-primary-600 text-5xl">{{ status }}</h1>

            <h6 class="mb-2 text-2xl font-bold text-center text-gray-800 md:text-3xl">
                {{ description }}
            </h6>
            <div class="p-4">
                <a :href="home" class="button is-primary">{{ __('Back to home page') }}</a>
            </div>

            <img class="max-w-xl" :src="asset_path('/img/not-found.svg')" />
        </div>
    </div>
</template>
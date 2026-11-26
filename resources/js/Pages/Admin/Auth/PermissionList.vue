<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { computed } from 'vue';

const props = defineProps(['permissions']);

const title = __('Danh sách quyền hạn');
const breadcrumb = [
    { title: title }
];

const listPermissions = computed(() => {
    let permissions = props.permissions.sort();

    let result = {};
    let currentGroup = '';
    for (let i = 0; i < permissions.length; i++) {
        let permission = permissions[i];
        let dotIndex = permission.indexOf('.');
        let group = permission.substring(0, dotIndex);
        if (group !== currentGroup) {
            result[group] = [];
            currentGroup = group;
        }
        if (result[currentGroup]) {
            result[currentGroup].push(permission);
        }

    }

    return result;
});

</script>

<template>
    <AdminLayout :title="title" :breadcrumb="breadcrumb">

        <GCard>
            <template #title>{{ __('Danh sách quyền hạn') }}</template>

            <section class="grid md:grid-cols-3 gap-4" v-if="listPermissions">
                <div v-for="(list, key) in listPermissions">
                    <h3 class="font-bold">{{ key }}</h3>
                    <ul class="list-disc pl-4">
                        <li v-for="p in list">{{ p }}</li>
                    </ul>
                </div>
            </section>

        </GCard>
    </AdminLayout>
</template>
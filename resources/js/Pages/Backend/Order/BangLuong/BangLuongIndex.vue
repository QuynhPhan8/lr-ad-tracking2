<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'resourceName',
    'routes',
    'role',
]);

const title = props.pageTitle;
const breadcrumb = [
    { title: title },
];
const mainTable = ref(null);
</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable id="table-data" ref="mainTable" v-bind="{ ...tableOptions, ...tableData }">

                <template #toolbarRight>
                    <Link :href="route(props.routes.create)" class="button is-primary" v-if="role === 'admin'">
                    {{ __('table.add_new') }}
                    </Link>
                </template>
                <template v-slot:cell-ten_bang_luong="{ row }">
                    <Link :href="route(routes.edit, row.id)" class="pe-2">
                        {{ row.ten_bang_luong }}
                        </Link>
                </template>

                <template v-slot:cell-actions="{ row }" v-if="role === 'admin'">
                    <GTableLinkEdit :href="route(routes.edit, row.id)" />
                    <GTableActionDelete :action-url="route(routes.delete, row.id)" :record="row"
                        :record-label="resourceName" title-attribute="ten_bang_luong" />
                </template>

            </GTable>
        </GCard>
    </AppLayout>

</template>
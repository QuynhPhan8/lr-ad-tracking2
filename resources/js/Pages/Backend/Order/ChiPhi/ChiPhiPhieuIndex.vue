<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'resourceName',
    'routes',
]);

const title = props.pageTitle;
const breadcrumb = [
    { title: title },
];


</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class=" mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data"
                v-bind="{ ...tableOptions, ...tableData }"
            >

                <template #toolbarRight>
                    <Link :href="route(props.routes.create)" class="button is-primary">
                        {{ __('table.add_new') }}
                    </Link>
                </template>

                <template v-slot:cell-ten="{ row }">
                    <Link :href="route(routes.edit, row.id)" class="pe-2">
                        <span v-tooltip :aria-label="row.ten">
                            {{row.ten}}
                        </span>
                    </Link>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit :href="route(routes.edit, row.id)" />
                    <GTableActionDelete :record="row"
                        :record-label="resourceName" :action-url="route(routes.delete, row.id)"
                        title-attribute="ten" />
                </template>
            </GTable>
        </GCard>
    </AppLayout>
</template>
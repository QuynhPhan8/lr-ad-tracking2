<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    GTable,
    GTableLinkEdit,
    GTableActionDelete,
    GTableActionRestore,
    GTableActionForceDelete,
    GTableBulkDelete,
    GTableBulkRestore,
    GTableBulkForceDelete,
} from '@/Components/Table/table';
import { ref } from 'vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'breadcrumb',
    'resourceName',
    'routes',
    'isTrash',
]);

</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">

        <GCard>
            <GTable id="table-data"
                ref="mainTable"
                v-bind="{ ...tableOptions, ...tableData }"
            >
                <template #toolbarRight>
                    <Link :href="route(props.routes.create)" class="button is-secondary">
                        {{ __('table.add_new') }}
                    </Link>
                </template>
                <template #toolbarBulkActions>
                    <GTableBulkDelete v-if="!isTrash" :record-label="resourceName"
                        :action-url="route(routes.bulk_delete)"
                        :table="mainTable"
                    />

                    <GTableBulkRestore v-if="isTrash" :record-label="resourceName"
                        :action-url="route(routes.bulk_restore)"
                        :table="mainTable"
                    />

                    <GTableBulkForceDelete v-if="isTrash" :record-label="resourceName"
                        :action-url="route(routes.bulk_force_delete)"
                        :table="mainTable"
                    />
                </template>

                <template v-slot:cell-title="{ row }">
                    <Link v-if="row.allows.update" :href="route(routes.edit, row.id)" class="font-medium"
                        :class="{ 'text-gray-400': row.trashed }"
                    >
                        {{ row.title }}
                    </Link>
                    <span v-else>{{ row.title }}</span>
                    <span v-if="row.append_status" class="text-gray-500 font-medium"> — {{ row.status }}</span>
                </template>

                <template v-slot:cell-published_at="{ row }">
                    <span>{{ row.status }}</span><br />
                    <span v-if="row.published_at">{{ row.published_at }}</span>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit v-if="row.allows.update" :href="route(routes.edit, row.id)" />

                    <GTableActionDelete v-if="!row.trashed && row.allows.delete" :confirm-item="row.title" :confirm-title="resourceName"
                        :action-url="route(routes.delete, row.id)"
                    />

                    <GTableActionRestore v-if="row.trashed && row.allows.delete" :confirm-item="row.title" :confirm-title="resourceName"
                        :action-url="route(routes.restore, row.id)" title-attribute="title"
                    />

                    <GTableActionForceDelete v-if="row.trashed && row.allows.delete" :confirm-item="row.title" :confirm-title="resourceName"
                        :action-url="route(routes.delete, row.id)" title-attribute="title"
                    />

                </template>
            </GTable>
        </GCard>
    </AppLayout>
</template>
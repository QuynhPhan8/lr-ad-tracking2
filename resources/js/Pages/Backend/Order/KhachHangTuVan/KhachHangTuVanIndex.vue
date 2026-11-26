<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import KhachHangTuVanPreview from './KhachHangTuVanPreview.vue';
import { ref } from 'vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'breadcrumb',
    'resourceName',
    'routes',
]);

const title = props.pageTitle;

function truncate(text, length) {
    const maxLength = parseInt(length); // Độ dài tối đa
    return text && text.length > maxLength
        ? text.substring(0, maxLength) + "..."
        : text;
}
const previewOffcanvas = ref(null);
const previewItem = ref(null);
const previewOpen = ref(false);

function preview(item) {
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            previewItem.value = response.data;
            previewOpen.value = true;
            previewOffcanvas.value?.reset();
        });
}
</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data" v-bind="{ ...tableOptions, ...tableData }">

                <template #toolbarRight>
                    <Link :href="route(props.routes.create)" class="button is-primary">
                    {{ __('table.add_new') }}
                    </Link>
                </template>

                <template v-slot:cell-ten="{ row }">
                    <Link :href="route(routes.edit, row.id)" class="pe-2">
                        <span v-tooltip :aria-label="row.ten">
                            {{ truncate(row.ten, 20) }}
                        </span>
                    </Link>
                    <button  class="button is-sm float-button" @click="preview(row)" :class="{ '!hidden': row.trashed }">
                        <i class='bi bi-pencil-square'></i>
                    </button>
                </template>

                <template v-slot:cell-ghi_chu="{ row }">
                    <span v-tooltip :aria-label="row.ghi_chu">
                        {{ truncate(row.ghi_chu, 40) }}
                    </span>

                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit :href="route(routes.edit, row.id)" />
                    <GTableActionDelete :action-url="route(routes.delete, row.id)" :record="row"
                        :record-label="resourceName" title-attribute="ten" />
                </template>
            </GTable>
            <KhachHangTuVanPreview ref="previewOffcanvas" :open="previewOpen" :item="previewItem"  @close="previewOpen = !previewOpen"/>
        </GCard>
    </AppLayout>
</template>
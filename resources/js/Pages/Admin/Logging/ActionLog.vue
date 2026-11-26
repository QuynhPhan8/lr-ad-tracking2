<script setup>
import AppLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

import { GTable } from '@/Components/Table/table';
import LogDetailOffcanvas from './LogDetailOffcanvas.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'isIndex',
    'pageTitle',
    'breadcrumb',
    'modelType',
    'modelLogs',
]);

let mainTable = ref({});

const openDetail = ref(false);
const detail = ref(null);
const selectedModel = ref(props.modelType ?? '');

function showDetail(item) {
    detail.value = item;
    openDetail.value = true;
}

function reload() {
    router.reload({ only: ['tableData'] });
}

function loadLogs()
{
    router.get(route('admin.activity-log.index', selectedModel.value));
}

</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">

        <GCard>
            <!---------- Table ---------->
            <GTable ref="mainTable" id="table-data" v-bind="{ ...tableOptions, ...tableData }" :has-actions="false">

                <template #toolbarLeft>
                    <section v-if="isIndex" class="order-first w-72">
                        <select class="form-select" @change="loadLogs" v-model="selectedModel">
                            <option value="">-- {{ __('Chọn đối tượng để xem log') }} --</option>
                            <option v-for="item in modelLogs" :value="item.value">{{ item.label }}</option>
                        </select>
                    </section>
                </template>

                <template #toolbarRight>
                    <button class="button is-secondary" @click="reload"><i class="bi bi-arrow-clockwise"></i> {{ __('Tải lại') }}</button>
                </template>

                <template #cell-user_name="{ row }">
                    <span>{{ row.user_name }} #{{ row.user_id }}</span>
                </template>

                <template #cell-action="{ row }">
                    <span :class="'is-event-' + row.action">{{ row.action }}</span>
                </template>

                <template #cell-model_type="{ row }">
                    <span>{{ row.model_type }} #{{ row.model_id }}</span>
                </template>

                <template #cell-description="{ row }">
                    <div v-html="row.description"></div>
                    <div class="float-button">
                        <a href="#" class="button is-sm" @click.prevent="showDetail(row)">{{ __('Chi tiết') }}</a>
                        <Link v-if="isIndex" :href="route('admin.activity-log.history', { id: row.id, type: row.model_type })" class="ml-2 button is-sm">{{ __('Lịch sử') }}</Link>
                    </div>
                </template>
            </GTable>
        </GCard>

        <LogDetailOffcanvas :item="detail" :open="openDetail" @close="openDetail = !openDetail" />

    </AppLayout>
</template>

<style>
    .is-event-create { color: #047857 }
    .is-event-update { color: #3b82f6 }
    .is-event-restore { color: #0891b2}
    .is-event-delete { color: #ef4444 }
</style>
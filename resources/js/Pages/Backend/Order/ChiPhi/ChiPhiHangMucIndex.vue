<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import {  useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput } from '@/Components/GForms/form';
import GSelect from '@/Components/GForms/GSelect.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
    'danhMucIds',
]);

const title = props.pageTitle;
const breadcrumb = [
    { title: title },
];

const formDialog = ref(null);
const formMode = ref('create');

const newItem = () => {
    let item = {
        id: 0,
        ten: '',
        danh_muc_id: '',
    };

    return item;
}

const form = useForm(newItem());

function getFormTitle()
{
    return formMode.value === 'create' ? props.createTitle : props.editTitle
}

function openCreateForm()
{
    form.reset();
    formMode.value = 'create';
    formDialog.value.showModal();
}

function openEditForm(item)
{
    form.processing = true;
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            let cat = response.data;
            form.id = cat.id;
            form.ten = cat.ten;
            form.danh_muc_id = cat.danh_muc_id;

            formMode.value = 'edit';
            formDialog.value.showModal();
            form.processing = false;
        });
}

function submitForm()
{
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    }
}

</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="max-w-5xl mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data"
                v-bind="{ ...tableOptions, ...tableData }"
            >

                <template #toolbarRight>
                    <button class="button is-primary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />
                    <GTableActionDelete
                        :action-url="route(props.routes.delete, row.id)"
                        :record="row"
                        :record-label="resourceName"
                        title-attribute="ten"
                    />
                </template>
            </GTable>
        </GCard>
    </AppLayout>

    <GDialog ref="formDialog">
        <template #title>
            {{ getFormTitle() }}
        </template>
        <template #content>
            <GForm id="formEdit" @submit="submitForm">
                <GField :label="__('Tên')" for="ten" :error="form.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="form.ten" />
                </GField>
                <GField :label="__('Danh mục chi phí')" for="danh_muc_id" :error="form.errors.danh_muc_id" required>
                    <GSelect id="danh_muc_id" v-model="form.danh_muc_id" :options="danhMucIds" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại') }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>
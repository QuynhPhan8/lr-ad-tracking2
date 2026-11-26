<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput } from '@/Components/GForms/form';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
    'admin',
]);

const formDialog = ref(null);
const formMode = ref('create');

const form = useForm({
    ...props.admin
});

function getFormTitle()
{
    return formMode.value === 'create' ? props.createTitle : props.editTitle
}

function openEditForm(item)
{
    form.processing = true;
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            let cat = response.data;
            form.id = cat.id;
            form.ten = cat.ten;
            form.so_dien_thoai = cat.so_dien_thoai;
            form.dia_chi = cat.dia_chi;
            form.type = 'admin';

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
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb" content-class="max-w-5xl mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data"
                v-bind="{ ...tableOptions, ...tableData }"
            >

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
                <input type="hidden" v-model="form.type">
                <GField :label="__('Tên')" for="ten" :error="form.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="form.ten" />
                </GField>

                <GField :label="__('Số điện thoại')" for="so_dien_thoai" :error="form.errors.so_dien_thoai" required>
                    <GTextInput id="so_dien_thoai" v-model="form.so_dien_thoai" />
                </GField>

                <GField :label="__('Địa chỉ')" for="dia_chi" :error="form.errors.dia_chi">
                    <GTextInput id="dia_chi" v-model="form.dia_chi" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại') }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>
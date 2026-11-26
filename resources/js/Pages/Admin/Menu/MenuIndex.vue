<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, onMounted } from 'vue';
import { router, useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GSelect from '@/Components/GForms/GSelect.vue';

const props = defineProps(['rows', 'columns', 'menuPositions']);

const title = __('Quản lý menu');
const breadcrumb = [
    { title: title }
];

const formDialog = ref(null);
const formMode = ref('create');

const form = useForm({
    id: 0,
    name: '',
    position: '',
});

function getFormTitle()
{
    return formMode.value === 'create' ?
        __('Thêm mới :name', { name: __('menu') }) :
        __('Chỉnh sửa :name', { name: __('menu') });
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
    axios.get(route('admin.menu.edit', item.id))
        .then((response) => {
            let editItem = response.data.data;

            form.id = editItem.id;
            form.name = editItem.name;
            form.position = editItem.position;

            formMode.value = 'edit';
            formDialog.value.showModal();
            form.processing = false;
        });
}

function submitForm()
{
    if (formMode.value == 'edit') {
        form.put(route('admin.menu.update', form.id), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    } else {
        form.post(route('admin.menu.store'), {
            onSuccess: () => {
                form.reset();
                formDialog.value.close();
            }
        });
    }
}

</script>

<template>
    <AdminLayout :title="title" :breadcrumb="breadcrumb">

        <GCard>
            <template #title>{{ __('Danh sách menu') }}</template>

            <GTable class="table-data"
                :rows="rows"
                :columns="columns"
            >

                <template #toolbarRight>
                    <button class="button is-primary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>

                <template v-slot:cell-name="{ row }">
                    <a href="#" @click.prevent="openEditForm(row)">{{ row.name }}</a>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <Link :href="route('admin.menu.items', row.id)" class="">{{ __('Links') }}</Link>
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />
                    <GTableActionDelete
                        :action-url="route('admin.menu.destroy', row.id)"
                        :confirm-item="row.name"
                        :confirm-title="__('menu')"
                    />
                </template>
            </GTable>
        </GCard>
    </AdminLayout>

    <GDialog ref="formDialog">
        <template #title>
            {{ getFormTitle() }}
        </template>
        <template #content>
            <GForm id="formEdit" @submit="submitForm">
                <GField :label="__('Tên')" for="name" :error="form.errors.name" required>
                    <GTextInput autofocus id="name" v-model="form.name" />
                </GField>
                <GField :label="__('Vị trí')" for="position" :error="form.errors.position">
                    <GSelect id="position"
                        v-model="form.position"
                        :options="menuPositions"
                        :placeholder="__('Chọn vị trí')"
                    />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại') }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>
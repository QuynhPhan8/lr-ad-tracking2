<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, onMounted } from 'vue';
import { router, useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput, GSelect, GColorPicker } from '@/Components/GForms/form';
import GBadge from '@/Components/GBadge.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
    'parentOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
    'taxonomy',
]);

const title = props.pageTitle;
const breadcrumb = [
    { title: title },
];

const formDialog = ref(null);
const formMode = ref('create');
const parentOptions2 = ref(props.parentOptions);

const newItem = () => {
    let item = {
        id: 0,
        name: '',
        type: props.taxonomy.name,
        slug: null,
        color: null,
        display_order: null,
        parent_id: null,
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
    parentOptions2.value = props.parentOptions;
    formDialog.value.showModal();
}

function openEditForm(item)
{
    form.processing = true;
    axios.get(route(props.routes.find, item.id))
        .then((response) => {
            let cat = response.data.item;
            form.id = cat.id;
            form.name = cat.name;
            form.parent_id = cat.parent_id;
            form.slug = cat.slug;
            form.display_order = cat.display_order;
            form.color = cat.color;

            parentOptions2.value = response.data.parentOptions;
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
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="max-w-5xl">
        <GCard>
            <GTable class="table-data"
                v-bind="{ ...tableOptions, ...tableData }"
            >
                <template #toolbarRight>
                    <button class="button is-secondary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>
                <template v-slot:cell-name="{ row }">
                    <a href="#" @click.prevent="openEditForm(row)">
                        <GBadge v-if="taxonomy.hasColor" :color="row.color">{{ row.name }}</GBadge>
                        <span class="font-medium" v-else>{{ row.name }}</span>
                    </a>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />
                    <GTableActionDelete
                        :action-url="route(props.routes.delete, row.id)"
                        :confirm-title="__('chuyên mục')"
                        :confirm-item="row.name"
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
                <GField :label="__('Tên')" for="name" :error="form.errors.name" required>
                    <GTextInput autofocus id="name" v-model="form.name" />
                </GField>

                <GField v-if="taxonomy.hasSlug" :label="__('Slug')" for="slug" :error="form.errors.slug">
                    <GTextInput id="slug" v-model="form.slug" />
                </GField>

                <GField v-if="taxonomy.hierarchical" :label="taxonomy.parent_label" for="parent_id" :error="form.errors.parent_id">
                    <GSelect id="parent_id" v-model="form.parent_id"
                        :options="parentOptions2"
                    />
                </GField>

                <GField v-if="taxonomy.hasColor" :label="__('Color')" for="color" :error="form.errors.color">
                    <GColorPicker id="color" v-model="form.color" />
                </GField>

                <GField v-if="taxonomy.hasDisplayOrder" :label="__('Thứ tự')" for="display_order" :error="form.errors.display_order" required>
                    <GTextInput type="number" id="display_order" v-model="form.display_order" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại') }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

import { GTable, GTableLinkEdit, GTableActionDelete } from '@/Components/Table/table';
import GDialog from '@/Components/GDialog.vue';
import { GTextInput } from '@/Components/GForms/form';
import ConfirmDialog from '@/helpers/confirm-dialog';

const props = defineProps([
    'tableData',
    'tableOptions',
    'pageTitle',
    'tableTitle',
    'createTitle',
    'editTitle',
    'resourceName',
    'routes',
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

const mainTable = ref(null);

async function activateUser(item) {
    let isActive = item.active;
    const dialog = new ConfirmDialog({
    questionText: __('Bạn có chắc muốn thay đổi trạng thái của mặt hàng <b>:name</b>?', { name: item.ten }),
    questionTitle: item.active ? __('Đóng mặt hàng') : __('Mở mặt hàng')
    });
    const confirmOk = await dialog.confirm();
    if (confirmOk) {
        mainTable.value.setLoadingState(true);
        let method = isActive ? 'delete' : 'post';
        let url = isActive ?
            route('backend.mathang.deactive-mat-hang', item.id) :
            route('backend.mathang.active-mat-hang');
        let data = isActive ? null : { id: item.id };
        axios({
            method: method,
            url: url,
            data: data
        }).then((res) => {
            item.active = !isActive;
            ToastSuccess(res.data.message);
        })
        .catch(function (error) {
            ToastError(error.response.data.message);
        })
        .finally(function () {
            mainTable.value.setLoadingState(false);
        });
    }
}

</script>

<template>
    <AppLayout :title="title" :breadcrumb="breadcrumb" content-class="max-w-5xl mx-auto">

        <GCard>
            <template #title>{{ tableTitle }}</template>

            <GTable class="table-data"
                ref="mainTable"
                v-bind="{ ...tableOptions, ...tableData }"
            >
            <template #toolbarRight>
                    <button class="button is-primary" @click.prevent="openCreateForm">
                        {{ __('table.add_new') }}
                    </button>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <GTableLinkEdit type="button" @click.prevent="openEditForm(row)" />
                    <button type="button" href="#" class="z-10"
                            @click.prevent="activateUser(row)"
                            v-tooltip :aria-label="row.active ? __('Đóng mặt hàng') : __('Mở mặt hàng')"
                        >
                            <i v-if="row.active" class="bi bi-lock text-warning-500"></i>
                            <i v-else class="bi bi-unlock text-success-500"></i>
                        </button>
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
                <GField :label="__('Tên mặt hàng')" for="ten" :error="form.errors.ten" required>
                    <GTextInput autofocus id="ten" v-model="form.ten" />
                </GField>
            </GForm>
        </template>
        <template #footer>
            <button class="button is-primary mr-2" :disabled="form.processing" form="formEdit">{{ __('Lưu lại') }}</button>
            <button class="button" :disabled="form.processing" @click.prevent="formDialog.close()">{{ __('Huỷ') }}</button>
        </template>

    </GDialog>
</template>
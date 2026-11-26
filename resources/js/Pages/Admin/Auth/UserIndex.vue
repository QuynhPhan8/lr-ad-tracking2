<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { GTable, GTableLinkEdit, GTableActionDelete, GTableActionRestore, GTableActionForceDelete } from '@/Components/Table/table';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import GBadge from '@/Components/GBadge.vue';

const props = defineProps([
    'tableData',
    'tableOptions',
]);

const title = __('Quản lý tài khoản');
const breadcrumb = [
    { title: title }
];

const mainTable = ref(null);

async function activateUser(user) {

    let isActive = user.active;

    const dialog = new ConfirmDialog({
        questionText: __('Bạn có chắc muốn thay đổi trạng thái của tài khoản <b>:name</b>?', { name: user.name }),
        questionTitle: user.active ? __('Đóng tài khoản') : __('Mở tài khoản')
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        mainTable.value.setLoadingState(true);
        let method = isActive ? 'delete' : 'post';
        let url = isActive ?
            route('admin.active-user.destroy', user.id) :
            route('admin.active-user.store');
        let data = isActive ? null : { id: user.id };

        axios({
            method: method,
            url: url,
            data: data
        }).then((res) => {
            user.active = !isActive;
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

function verifyEmail(user)
{
    axios({
        method: 'post',
        url: route('admin.users.verify-email', user.id),
    }).then((res) => {
        user.verified = !user.verified;
        ToastSuccess(res.data.message);
    })
    .catch(function (error) {
        ToastError(error.response.data.message);
    })
    .finally(function () {
        mainTable.value.setLoadingState(false);
    });
}

</script>

<template>
    <AdminLayout :title="title" :breadcrumb="breadcrumb">

        <GCard>
            <GTable id="table-data"
                ref="mainTable"
                v-bind="{ ...tableOptions, ...tableData }"
            >
                <template #toolbarRight>
                    <Link :href="route('admin.users.create')" class="button is-secondary">
                        {{ __('table.add_new') }}
                    </Link>
                </template>

                <template v-slot:cell-name="{ row }">
                    <div class="flex gap-2">
                        <img class="avatar is-sm inline-block mr-2" :src="row.profile_photo_url" />
                        <div>
                            <Link :href="route('admin.users.edit', row.id)" class="font-medium"
                                :class="{ 'text-red-500': row.is_master_admin, 'text-gray-400': row.trashed }"
                            >
                                {{ row.name }}
                            </Link>
                            <p class="text-gray-500">{{ row.username }}</p>
                        </div>
                    </div>
                </template>

                <template v-slot:cell-email="{ row }">
                    <span class="block mb-1">{{ row.email }} </span>
                    <a href="#" @click.prevent="verifyEmail(row)" v-if="!row.verified"><i class="bi bi-envelope-check"></i> {{ __('Xác thực email') }}</a>
                </template>

                <template v-slot:cell-actions="{ row }">
                    <template v-if="!row.is_master_admin || $page.props.auth.user.isMasterAdmin">
                        <GTableLinkEdit :href="route('admin.users.edit', row.id)" />

                        <button type="button" v-if="!row.trashed" href="#"
                            @click.prevent="activateUser(row)"
                            v-tooltip="row.active ? __('Đóng tài khoản') : __('Mở tài khoản')"
                            data-left="30%"
                        >
                            <i v-if="row.active" class="bi bi-lock text-warning-500"></i>
                            <i v-else class="bi bi-unlock text-success-500"></i>
                        </button>

                        <GTableActionDelete v-if="!row.trashed" :confirm-item="row.name" :confirm-title="__('tài khoản')"
                            :action-url="route('admin.users.destroy', row.id)"
                        />

                        <GTableActionRestore v-if="row.trashed" :confirm-item="row.name" :confirm-title="__('tài khoản')"
                            :action-url="route('admin.users.restore', row.id)"
                        />

                        <GTableActionForceDelete v-if="row.trashed" :confirm-item="row.name" :confirm-title="__('tài khoản')"
                            :action-url="route('admin.users.destroy', row.id)"
                        />

                        <Link as="button" v-if="$page.props.auth.user.canImpersonate && row.canBeImpersonated"
                            :href="route('impersonate', row.id)" v-tooltip aria-label="Impersonate" tooltip-align-right
                        >
                            <i class="bi bi-person-bounding-box"></i>
                        </Link>
                    </template>
                </template>
            </GTable>
        </GCard>
    </AdminLayout>
</template>
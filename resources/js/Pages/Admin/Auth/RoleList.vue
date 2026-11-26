<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';
import { GSelect } from '@/Components/GForms/form.js'

const props = defineProps(['roles', 'permissions']);

const title = __('Danh sách nhóm tài khoản');
const breadcrumb = [
    { title: title }
];

const roleOptions = props.roles.map((x) => ({
    value: x.key,
    label: x.name,
}));

const selectedRoleId = ref(null);

const selectedRole = computed(() => {
    return props.roles.find(x => x.key === selectedRoleId.value);
});

const listPermissions = computed(() => {
    let permissions = props.permissions.sort();

    let result = {};
    let currentGroup = '';
    for (let i = 0; i < permissions.length; i++) {
        let permission = permissions[i];
        let dotIndex = permission.indexOf('.');
        let group = permission.substring(0, dotIndex);
        if (group !== currentGroup) {
            result[group] = [];
            currentGroup = group;
        }
        if (result[currentGroup]) {
            result[currentGroup].push(permission);
        }

    }

    return result;
});

function getPermissionIcon(permission, rolePermissions)
{
    return rolePermissions.includes(permission) ?
        'bi bi-check-lg text-green-500' :
        'bi bi-dot text-gray-300';
}

function getPermissionClass(permission, rolePermissions)
{
    return rolePermissions.includes(permission) ?
        '' :
        'text-gray-300';
}

</script>

<template>
    <AdminLayout :title="title" :breadcrumb="breadcrumb">

        <GCard>
            <template #title>{{ __('Danh sách nhóm tài khoản') }}</template>

            <GField label="Chọn nhóm" class="w-52 mb-4">
                <GSelect :options="roleOptions" v-model="selectedRoleId" />
            </GField>

            <section class="" v-if="selectedRole">
                <h3 class="font-bold text-lg mb-2">{{ selectedRole.name }}</h3>
                <div class="grid md:grid-cols-3 gap-4">
                    <div v-for="(list, key) in listPermissions">
                        <h3 class="font-bold mb-1">{{ key }}</h3>
                        <p v-for="p in list" class="mb-1"
                            :class="getPermissionClass(p, selectedRole.permissions)"
                        >
                            <i :class="getPermissionIcon(p, selectedRole.permissions)"></i> {{ p }}
                        </p>
                    </div>
                </div>
            </section>



        </GCard>
    </AdminLayout>
</template>
<script setup>
import { GTable } from '@/Components/Table/table';

defineProps(['posts', 'columns']);

</script>

<template>
    <GCard>
        <template #title>{{ __('Bài viết mới nhất') }}</template>
        <GTable :rows="posts" :columns="columns" :has-actions="false">
            <template #toolbarRight>
                <Link :href="route('backend.post.index')">{{ __('Xem tất cả') }}</Link>
                <Link :href="route('backend.post.create')" class="button is-secondary">
                    {{ __('table.add_new') }}
                </Link>
            </template>

            <template v-slot:cell-title="{ row }">
                <Link v-if="row.can_edit" :href="route('backend.post.edit', row.id)" class="font-medium">
                    {{ row.title }}
                </Link>
                <span v-else>{{ row.title }}</span>
                <span v-if="row.append_status" class="text-gray-500 font-medium"> — {{ row.status }}</span>
            </template>
        </GTable>
    </GCard>

</template>
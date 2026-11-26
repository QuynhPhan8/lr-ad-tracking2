<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GTextarea from '@/Components/GForms/GTextarea.vue';
import GTextEditor from '@/Components/GForms/GTextEditor.vue';
import GSelect from '@/Components/GForms/GSelect.vue';
import GSelect2 from '@/Components/GForms/GSelect2.vue';
import GImagePicker from '@/Components/GForms/GImagePicker.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';
import DeleteAction from '@/Components/Actions/DeleteAction.vue';
import ForceDeleteAction from '@/Components/Actions/ForceDeleteAction.vue';
import RestoreAction from '@/Components/Actions/RestoreAction.vue';
import GBadge from '@/Components/GBadge.vue';

const props = defineProps([
    'post',
    'categories',
    'listPostStatus',
    'pageTitle',
    'formTitle',
    'trashedMessage',
    'breadcrumb',
    'routes',
    'resourceName'
]);

const formMode = computed(() => props.post?.id > 0 ? 'edit' : 'create');

const form = useForm({
    ...props.post
});

const status = computed(() => {
    const itemStatus = props.post?.id ?
        props.listPostStatus.find(x => x.value === props.post.post_status) :
        null;

    return itemStatus;
});

const submit = () => {
    if (formMode.value == 'edit') {
        form.put(route(props.routes.update, form.id), {
            onSuccess: () => {
                form.defaults(props.post)
                form.reset();
            }
        });
    } else {
        form.post(route(props.routes.store), {
            onSuccess: () => {
                form.defaults(props.post)
                form.reset();
            }
        });
    }
}

</script>

<template>
    <AppLayout :title="pageTitle" :breadcrumb="breadcrumb">
        <GForm @submit="submit">
            <div class="grid md:grid-cols-3 gap-4">
                <div class="md:col-span-2 space-y-4">
                    <GCard>
                        <template #title>{{ formTitle }}</template>
                        <template #title-after>
                            <GBadge color="danger" v-if="post.is_trashed">{{ __('Đã xoá') }}</GBadge>
                        </template>

                        <div class="space-y-2">
                            <GField :label="__('Tiêu đề')" for="title" :error="form.errors.title" required>
                                <GTextInput id="title" v-model="form.title" />
                            </GField>

                            <GField :label="__('Slug')" for="slug" :error="form.errors.slug">
                                <GTextInput id="slug" v-model="form.slug" />
                            </GField>

                            <div class="grid md:grid-cols-2 gap-4">
                                <GField :label="__('Chuyên mục')" for="category_ids" :error="form.errors.category_ids">
                                    <GSelect2 id="category_ids" v-model="form.category_ids" multiple
                                        :options="categories"
                                        :placeholder="__('Chọn chuyên mục')"
                                    />
                                </GField>
                                <GField :label="__('Chuyên mục chính')" for="category_id" :error="form.errors.category_id">
                                    <GSelect id="category_id" v-model="form.category_id"
                                        :options="categories"
                                        :placeholder="__('Chọn chuyên mục')"
                                    />
                                </GField>
                            </div>

                            <GField :label="__('Tags')" for="tag_ids" :error="form.errors.tag_ids">
                                <GSelect2 id="tag_ids" v-model="form.tag_ids" multiple
                                    autocomplete
                                    :search-url="route(routes.term_autocomplete, 'tag')"
                                />
                            </GField>

                            <GField :label="__('Tóm tắt')" for="excerpt" :error="form.errors.excerpt" required>
                                <GTextarea id="excerpt" v-model="form.excerpt" />
                            </GField>

                            <GField :label="__('Nội dung')" for="content" :error="form.errors.content" required>
                                <GTextEditor id="content" v-model="form.content" />
                            </GField>

                        </div>
                    </GCard>
                </div>
                <div class="md:col-span-1">
                    <GCard class="mb-4">
                        <template #title>{{ __('Tình trạng') }}</template>
                        <template #title-after><GBadge v-if="status" size="sm" :color="status.color">{{ status.label }}</GBadge></template>

                        <div v-if="formMode === 'edit'" class="space-y-3 mb-3">
                            <div><span><strong>Ngày tạo: </strong> {{ post.created_at }}</span></div>
                            <div><span><strong>Người tạo: </strong> {{ post.creator_name }}</span></div>
                            <div><span><strong>Ngày cập nhật: </strong> {{ post.updated_at }}</span></div>
                            <div><span><strong>Người cập nhật: </strong> {{ post.editor_name }}</span></div>
                        </div>

                        <div class="space-y-2 mb-3">
                            <GField :label="__('Tình trạng')" for="post_status" :error="form.errors.post_status">
                                <GSelect id="post_status" v-model="form.post_status"
                                    :options="listPostStatus"
                                />
                            </GField>
                            <GField :label="__('Xuất bản')" for="published_at" :error="form.errors.published_at">
                                <GDatepicker enable-time id="published_at" v-model="form.published_at" />
                            </GField>
                        </div>

                        <div class="space-x-2">
                            <button type="submit" v-if="!post.is_trashed" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại') }}</button>
                            <DeleteAction v-if="!post.is_trashed && formMode === 'edit'"
                                class="ml-1"
                                :confirm-title="resourceName" :action-url="route(routes.delete, post.id)"
                                :disabled="form.processing"
                            />
                            <RestoreAction v-if="post.is_trashed"
                                class="ml-1"
                                :confirm-title="resourceName"
                                :action-url="route(routes.restore, post.id)"
                                :disabled="form.processing"
                            />
                            <ForceDeleteAction v-if="post.is_trashed"
                                class="ml-1"
                                :confirm-title="resourceName"
                                :action-url="route(routes.delete, post.id)"
                                :disabled="form.processing"
                            />
                        </div>
                    </GCard>

                    <!-- Hình đại diện -->
                    <GCard class="mb-4">
                        <template #title>{{ __('Hình đại diện') }} <span class="text-danger-500">(*)</span></template>
                        <GField :error="form.errors.image">
                            <GImagePicker v-model="form.image" :photo-url="form.image" />
                        </GField>
                    </GCard>
                </div>
            </div>
        </GForm>
    </AppLayout>
</template>
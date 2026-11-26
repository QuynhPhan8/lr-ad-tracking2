<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, onMounted } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { VueNestable, VueNestableHandle } from 'vue3-nestable';

import GDialog from '@/Components/GDialog.vue';
import GForm from '@/Components/GForms/GForm.vue';
import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GCheckbox from '@/Components/GForms/GCheckbox.vue';
import { nanoid } from 'nanoid';

const props = defineProps(['list', 'menu', 'menuTypes']);

const title = props.menu.name;
const breadcrumb = [
    { title: 'Menu', url: route('admin.menu.index') },
    { title: title }
];

const menuItems = ref(props.list);

const formEditDialog = ref(null);

const formAddItemTypeCustom = useForm({
    title: '',
    link: '',
});

const formAddMenuItem = ref({});
Object.keys(props.menuTypes).forEach(menuType => {
    formAddMenuItem.value[menuType] = [];
});

const editingItem = ref(null);
const formEditItem = useForm({
    title: '',
    link: '',
    type: '',
    css_class: '',
    target_blank: null,
});

function saveMenu() {
    router.post(route('admin.menu.items.store', props.menu.id), { items: menuItems.value }, {
        onSuccess: () => {
            menuItems.value = props.list
        },
    });
}

function addMenuItemTypeCustom() {
    let newItem = {
        id: nanoid(8),
        title: formAddItemTypeCustom.title,
        type: 'custom',
        link: formAddItemTypeCustom.link,
        url: formAddItemTypeCustom.link,
        css_class: null,
        target_blank: null,
        parent_id: null,
        children: []
    };

    menuItems.value.push(newItem);

    formAddItemTypeCustom.reset();
}

function addMenuItem(menuType) {
    let selectedValues = formAddMenuItem.value[menuType];

    selectedValues.forEach(x => {
        let item = props.menuTypes[menuType].list.find(y => y.value === x);

        let newItem = {
            id: nanoid(8),
            title: item.label,
            type: menuType,
            link: x,
            url: item.url,
            css_class: null,
            target_blank: null,
            parent_id: null,
            children: []
        };

        menuItems.value.push(newItem);
    });

    formAddMenuItem.value[menuType] = [];
}

function editItem(item) {
    editingItem.value = item;
    formEditItem.id = item.id;
    formEditItem.title = item.title;
    formEditItem.link = item.link;
    formEditItem.type = item.type;
    formEditItem.css_class = item.css_class;
    formEditItem.target_blank = item.target_blank;
    formEditDialog.value.showModal();
}

function submitEditForm() {
    editingItem.value.title = formEditItem.title;
    editingItem.value.link = formEditItem.link;
    editingItem.value.css_class = formEditItem.css_class;
    editingItem.value.target_blank = formEditItem.target_blank;

    //reset form edit
    formEditItem.reset();
    editingItem.value = null;

    formEditDialog.value.close();
}

function removeItem(item, index, isChild) {
    let path = getPathById(item.id);
    let parent = isChild ? getItemByPath(path.slice(0, -1), menuItems.value) : null;

    if (parent) {
        parent.children = parent.children.filter(child => child.id !== item.id);
        for (let i = 0; i < item.children.length; i++) {
            item.children[i].parent_id = parent.id;
            parent.children.push(item.children[i]);
        }
    } else {
        menuItems.value = menuItems.value.filter(child => child.id !== item.id);
        for (let i = 0; i < item.children.length; i++) {
            item.children[i].parent_id = null;
            menuItems.value.push(item.children[i]);
        }
    }
}

async function clearMenuItems()
{
    const dialog = new ConfirmDialog({
        questionText: __('Bạn có chắc muốn xóa hết các mục trong menu này không?'),
        questionTitle: __('Xóa hết'),
        type: 'danger',
    });

    const confirmOk = await dialog.confirm();

    if (confirmOk) {
        menuItems.value = [];
    }
}

function getItemByPath(path, items = menuItems.value) {
    let item = null;

    path.forEach(index => {
        const list = item && item.children ? item.children : items;
        item = list[index];
    });

    return item;
}

function getPathById(id, items = menuItems.value) {
    let path = [];

    items.every((item, i) => {
        if (item.id === id) {
            path.push(i);
        } else if (item.children) {
            const childrenPath = getPathById(id, item.children);

            if (childrenPath.length) {
                path = path.concat(i).concat(childrenPath);
            }
        }

        return path.length === 0;
    });

    return path;
}
</script>

<template>
    <AdminLayout :title="title" :breadcrumb="breadcrumb">
        <div class="grid md:grid-cols-3 gap-6">
            <section class="space-y-4">
                <!-- Thêm menu dạng thông thường -->
                <GCard class="">
                    <template #title>{{ __('Custom menu') }}</template>
                    <GForm @submit="addMenuItemTypeCustom">
                        <GField :label="__('Tiêu đề')" for="title" required>
                            <GTextInput autofocus id="title" v-model="formAddItemTypeCustom.title" />
                        </GField>
                        <GField :label="__('Link')" for="link">
                            <GTextInput id="link" v-model="formAddItemTypeCustom.link" />
                        </GField>
                        <div>
                            <button type="submit" class="button is-primary">{{ __('Thêm') }}</button>
                        </div>
                    </GForm>
                </GCard>

                <!-- Thêm menu dạng danh sách -->
                <GCard v-for="menuType in menuTypes">
                    <template #title>{{ menuType.label }}</template>
                    <GForm @submit="addMenuItem(menuType.value)">
                        <div class="max-h-60 overflow-y-auto border border-gray-200 px-4">
                            <GCheckbox multiple :options="menuType.list" v-model="formAddMenuItem[menuType.value]" />
                        </div>
                        <div>
                            <button type="submit" class="button is-primary">{{ __('Thêm') }}</button>
                        </div>
                    </GForm>
                </GCard>
                <!-- <pre>{{ menuItems }}</pre> -->
            </section>

            <!-- Menu items -->
            <GCard class="md:col-span-2">
                <div class="mb-6 space-x-1">
                    <button type="button" class="button is-primary" @click.prevent="saveMenu">{{ __('Lưu lại') }}</button>
                    <button type="button" class="button is-plain is-danger" @click.prevent="clearMenuItems">{{ __('Xóa hết') }}</button>
                </div>
                <vue-nestable :value="menuItems" @input="menuItems = $event" class="px-3" classProp="classProp">
                    <template v-slot="{ item, index, isChild }">
                        <vue-nestable-handle
                            class="handle flex items-center justify-between border rounded-lg outline-none border-b border-gray-200 bg-gray-50 hover:bg-gray-100"
                            :data-index="index" :data-is-child="isChild">
                            <div class="item-data items-center flex shrink min-w-0 px-3">
                                <div class="whitespace-nowrap overflow-hidden text-ellipsis">
                                    <i class="bi bi-list"></i> {{ item.title }} <a class="ml-2" target="_blank" :href="item.url"><i class="bi bi-box-arrow-up-right"></i></a>
                                </div>
                            </div>

                            <div class="buttons md:w-1/3 flex justify-end content-center items-center">
                                <div class="mr-3 text-gray-600">
                                    <span v-if="item.type === 'custom'">Custom</span>
                                    <span v-else>{{ menuTypes[item.type]?.label }}</span>
                                </div>
                                <button title="Edit" @click.prevent="editItem(item)"
                                    class="appearance-none cursor-pointer text-lg hover:text-primary mr-3">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <button title="Remove" @click.prevent="removeItem(item, index, isChild)"
                                    class="appearance-none cursor-pointer mr-1 text-lg text-danger-500">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </vue-nestable-handle>
                    </template>
                </vue-nestable>
                <div class="mt-6 space-x-1">
                    <button type="button" class="button is-primary" @click.prevent="saveMenu">{{ __('Lưu lại') }}</button>
                    <button type="button" class="button is-plain is-danger" @click.prevent="clearMenuItems">{{ __('Xóa hết') }}</button>
                </div>
            </GCard>
        </div>

        <GDialog ref="formEditDialog">
            <template #title>{{ __('Mục menu') }}</template>
            <template #content>
                <GForm id="formEdit" @submit="submitEditForm">
                    <GField :label="__('Tiêu đề')" for="title" required>
                        <GTextInput autofocus id="title" v-model="formEditItem.title" />
                    </GField>
                    <GField v-show="formEditItem.type === 'custom'" :label="__('Link')" for="link">
                        <GTextInput id="link" v-model="formEditItem.link" />
                    </GField>
                    <GField :label="__('CSS Class')" for="css_class">
                        <GTextInput id="css_class" v-model="formEditItem.css_class" />
                    </GField>
                    <GField>
                        <GCheckbox id="target_blank" v-model="formEditItem.target_blank" :label="__('Open in new tab')" />
                    </GField>
                </GForm>
            </template>
            <template #footer>
                <button class="button is-primary mr-2" :disabled="formEditItem.processing" form="formEdit">{{ __('Lưu lại') }}</button>
                <button class="button" :disabled="formEditItem.processing" @click.prevent="formEditDialog.close()">{{ __('Huỷ') }}</button>
            </template>

        </GDialog>
    </AdminLayout>
</template>
<style>
[dusk='nova-menus-detail-component'] #menu-builder-field {
    margin: -8px 0;
}

.menu-button {
    position: absolute;
    right: -12px;
    margin-top: -72px;
}

.nestable {
    position: relative;

    .nestable-list {
        margin: 0;
        padding: 0 0 0 40px;
        list-style-type: none;
    }

    >.nestable-list {
        padding: 0;
    }

    .nestable-item,
    .nestable-item-copy {
        margin: 10px 0 0;
    }

    .nestable-item:first-child,
    .nestable-item-copy:first-child {
        margin-top: 0;
    }

    .nestable-item .nestable-list,
    .nestable-item-copy .nestable-list {
        margin-top: 10px;
    }

    .nestable-item {
        position: relative;
    }
}

.handle {
    width: 100%;
    padding: 0 10px 0 0;
    height: 45px;
    line-height: 45px;
}

.nestable-item.is-dragging .nestable-list {
    pointer-events: none;
}

.nestable-item.is-dragging * {
    opacity: 0;
    filter: alpha(opacity=0);
}

.nestable-item.is-dragging:before {
    content: ' ';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(106, 127, 233, 0.274);
    border: 1px dashed rgb(73, 100, 241);
    -webkit-border-radius: 5px;
    border-radius: 5px;
}

.nestable-drag-layer {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 100;
    pointer-events: none;
}

.nestable-drag-layer>.nestable-list {
    position: absolute;
    top: 0;
    left: 0;
    padding: 0;
    background-color: rgba(106, 127, 233, 0.274);
}

.nestable [draggable='true'] {
    cursor: move;
}

.disabled {
    opacity: 0.5;
}

.btn-cascade-open {
    transform: rotate(180deg);
    transform-origin: center center;
}

.hide-cascade>ol {
    display: none;
}
</style>
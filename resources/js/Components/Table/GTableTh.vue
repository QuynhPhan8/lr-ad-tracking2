<script setup>
import { ref, computed } from 'vue';
import { columnTypes } from './tableEnums';

const props = defineProps({
    type: {
        type: String,
        default: columnTypes.Normal, // 'checkbox', 'normal', 'toggler', 'actions'
    },
    column: {
        type: Object,
    },
    sortOrder: {
        type: String,
        default: '', // '', 'asc', 'desc'
    },
    routerIndex: {
        type: String,
    }
});

const emit = defineEmits(['doSort']);
const classes = computed(() => {
    let classes = props.column?.headerClass;

    if (props.type == columnTypes.Normal) {
        if (props.column.sticky) {
            classes += ' sticky-col';
        }

        if (props.column.type == 'boolean') {
            classes += ' text-center';
        }

        if (props.column.sortable) {
            classes += ' ';

            if (props.sortOrder != '') {
                classes += ` is-sorted ${props.sortOrder}`;
            }
        }
    }

    if (props.type == columnTypes.Actions) {
        classes += " min-w-8"
    }

    return classes;
});

const onSort = () => {
    if (!props.column.sortable) {
        return;
    }

    let { sortOrder, column } = props;

    let newSort = sortOrder === 'asc' ? `-${column.name}` : column.name;

    emit('doSort', newSort);
}

const clearSort = () => {
    if (!props.column.sortable) {
        return;
    }

    emit('doSort', '');
}
</script>

<template>
    <th :class="classes" :style="{ width: column?.width }">
        <span v-if="type == columnTypes.Normal" class="flex items-centers" :class="{
            'justify-center': column.type == 'boolean' || column.align == 'center',
            'justify-end': column.align == 'right',
        }">
            <span v-html="column.label" @click="onSort" :class="{ 'cursor-pointer': column.sortable }"></span>
            <span v-if="column.sortable && sortOrder == 'asc'" @click="onSort"
                class="ml-2 flex items-center cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-sort-up-alt" viewBox="0 0 16 16">
                    <path
                        d="M3.5 13.5a.5.5 0 0 1-1 0V4.707L1.354 5.854a.5.5 0 1 1-.708-.708l2-1.999.007-.007a.498.498 0 0 1 .7.006l2 2a.5.5 0 1 1-.707.708L3.5 4.707V13.5zm4-9.5a.5.5 0 0 1 0-1h1a.5.5 0 0 1 0 1h-1zm0 3a.5.5 0 0 1 0-1h3a.5.5 0 0 1 0 1h-3zm0 3a.5.5 0 0 1 0-1h5a.5.5 0 0 1 0 1h-5zM7 12.5a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 0-1h-7a.5.5 0 0 0-.5.5z" />
                </svg>
            </span>
            <span v-else-if="column.sortable && sortOrder == 'desc'" @click="onSort"
                class="ml-2 flex items-center cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-sort-down" viewBox="0 0 16 16">
                    <path
                        d="M3.5 2.5a.5.5 0 0 0-1 0v8.793l-1.146-1.147a.5.5 0 0 0-.708.708l2 1.999.007.007a.497.497 0 0 0 .7-.006l2-2a.5.5 0 0 0-.707-.708L3.5 11.293V2.5zm3.5 1a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zM7.5 6a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zm0 3a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z" />
                </svg>
            </span>
            <span v-else-if="column.sortable && sortOrder == ''" @click="onSort"
                class="ml-2 flex items-center cursor-pointer">
                <svg class="w-4 h-4" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M12 8H8.001L8 20H6V8H2l5-5 5 5zm10 8l-5 5-5-5h4V4h2v12h4z"></path>
                </svg>
            </span>
            <!-- <span v-if="column.sortable && sortOrder != ''" @click="clearSort" class="ml-2 flex items-center cursor-pointer" :title="__('table.clear_sort')">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </span> -->
        </span>
        <span v-if="type == columnTypes.Toggler" class="cursor-pointer">&nbsp;</span>
    </th>
</template>
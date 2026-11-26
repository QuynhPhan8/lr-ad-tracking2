<script setup>
import { computed } from 'vue';

const props = defineProps({
    column: Object,
    row: Object,
    highlightNegativeNumber: Boolean,
    type: {
        type: String,
        default: 'normal', // 'normal', 'checkbox', 'toggler', 'actions'
    },
});

const emit = defineEmits(['toggle-detail']);

const classes = computed(() => {
    const { type, column, row, highlightNegativeNumber } = props;

    let classes = '';

    if (type == 'toggler') {
        return classes;
    }

    if (type == 'actions') {
        classes += ' is-actions';
        return classes;
    }

    if (column.class) {
        classes += column.class;
    }

    if (column.sticky) {
        classes += ' sticky-col';
    }

    if (column.nowrap) {
        classes += ' whitespace-nowrap';
    }

    switch (column.align) {
        case 'left':
            classes += ' text-left';
            break;
        case 'center':
            classes += ' text-center';
            break;
        case 'right':
            classes += ' text-right';
            break;
        default:
            if (column.type == 'number') {
                classes += ' text-right';
            } else if (column.type == 'boolean') {
                classes += ' text-center';
            }
            break;
    }

    if (column.type == 'number' && highlightNegativeNumber && row[column.name] < 0) {
        classes += ' text-danger-500';
    }

    return classes;
});

const toggleDetail = (e) => {
    emit('toggle-detail', e);
}

const has = Object.prototype.hasOwnProperty;

</script>

<template>
    <td v-if="type == 'normal'" :data-label="column.label" :class="classes" :style="{ width: column?.width }" :rowspan="column.rowspan" :colspan="column.colspan">
        <span v-if="!row || !has.call(row, column.name)"></span>
        <div v-else-if="column.display" v-html="column.display(row)"></div>
        <slot v-else>
            <span v-if="column.type == 'number'">
                {{ row[column.name] ? numberHelper.formatNumber(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'date'">
                {{ row[column.name] ? dateHelper.formatDate(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'datetime'">
                {{ row[column.name] ? dateHelper.formatDateTime(row[column.name]) : '' }}
            </span>
            <span v-else-if="column.type == 'boolean' && row[column.name]" class="text-success-500"
            :class="{ 'hidden': row['id'] === '' }">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="inline">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm-.997-4L6.76 11.757l1.414-1.414 2.829 2.829 5.656-5.657 1.415 1.414L11.003 16z" />
                </svg>
            </span>
            <!-- note: :class="{ 'hidden': row['id'] === '' }": để ẩn dòng cuối của row trong đơn hàng -->
            <span v-else-if="column.type == 'boolean' && !row[column.name]" class="text-danger-500"
            :class="{ 'hidden': row['id'] === '' }" >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="inline"><path fill="currentColor" d="M9.172 16.242 12 13.414l2.828 2.828 1.414-1.414L13.414 12l2.828-2.828-1.414-1.414L12 10.586 9.172 7.758 7.758 9.172 10.586 12l-2.828 2.828z"></path><path fill="currentColor" d="M12 22c5.514 0 10-4.486 10-10S17.514 2 12 2 2 6.486 2 12s4.486 10 10 10zm0-18c4.411 0 8 3.589 8 8s-3.589 8-8 8-8-3.589-8-8 3.589-8 8-8z"></path></svg>
            </span>
            <span v-else v-html="row[column.name] != null ? row[column.name] : ''"></span>
        </slot>
    </td>
</template>
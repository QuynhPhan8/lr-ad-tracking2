<script setup>
import { ref, computed } from 'vue';
import GTableFooterTd from './GTableFooterTd.vue';

const props = defineProps({
    columns: {
        type: Array,
        default: [],
    },
    data: Object,
    options: Object,
    hasCheckbox: {
        type: Boolean,
        default: false,
    },
    hasActions: {
        type: Boolean,
        default: false,
    }
});

const visibleColumns = computed(() => {
    return props.columns.filter((x) => x.visible);
});

const labelClass = computed(() => {
    const { options } = props;
    let classes = [options.labelClass];

    if (options.labelSticky) {
        classes.push('sticky-col');
    }

    switch (options.labelAlign) {
        case 'right':
            classes.push('text-right');
            break;
        case 'center':
            classes.push('text-center');
            break;
        default:
            break;
    }

    return classes.join(' ');
});

const labelColspan = computed(() => {
    let countStickyColumns = visibleColumns.value.filter((x) => x.sticky && x.visible).length;
    let colspan = countStickyColumns ? countStickyColumns : props.options.labelColspan;

    return props.options.hasCheckbox ? colspan + 1 : colspan;
})

</script>

<template>
    <template v-if="data && Object.keys(data).length">
        <template v-for="(row, rowIndex) in options.rows" :key="rowIndex">
            <tr class="table-footer-row" :class="[row.classes, options.rowClass, 'is-' + row.name]">
                <!-- label column -->
                <td :colspan="labelColspan" class="table-footer-label" :class="[row.labelClass, labelClass]">{{ row.label }}</td>
                <!-- data columns -->
                <template v-for="(col, colIndex) in visibleColumns" :key="colIndex">
                    <GTableFooterTd v-if="col.visible && colIndex >= labelColspan"
                        :column="col"
                        :row="data[row.name]"
                        class="table-footer-cell"
                        :class="options.cellClass"
                    >
                        <slot :name="'footer-' + col.name" :row="data[row.name]" :index="rowIndex"></slot>
                    </GTableFooterTd>
                </template>
                <!-- actions -->
                <td v-if="hasActions"></td>
            </tr>
        </template>
    </template>
</template>
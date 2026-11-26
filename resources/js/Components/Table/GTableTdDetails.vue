<script setup>

const props = defineProps({
    columns: Array,
    row: Object,
    colspan: Number,
});

</script>

<template>
    <td :colspan="colspan">
        <div class="space-y-4">
            <div v-for="(col, colIndex) in columns" :key="colIndex" :data-label="col.label" class="">
                <div class="mr-2 shrink-0" v-if="col.label"><strong>{{ col.label }}:</strong></div>
                <div class="" v-if="col.display" v-html="col.display(row)"></div>
                <slot v-else :name="'cell-' + col.name" v-bind="col">
                    <span class="" v-if="col.type == 'number'">
                        {{ row[col.name] ? numberHelper.formatNumber(row[col.name]) : '' }}
                    </span>
                    <span class="" v-else-if="col.type == 'date'">
                        {{ row[col.name] ? dateHelper.formatDate(row[col.name]) : '' }}
                    </span>
                    <span class="" v-else-if="col.type == 'datetime'">
                        {{ row[col.name] ? dateHelper.formatDateTime(row[col.name]) : '' }}
                    </span>
                    <span class=" text-success-500" v-else-if="col.type == 'boolean' && row[col.name]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm-.997-4L6.76 11.757l1.414-1.414 2.829 2.829 5.656-5.657 1.415 1.414L11.003 16z" />
                        </svg>
                    </span>
                    <span class=" text-danger-500" v-else-if="col.type == 'boolean' && !row[col.name]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="md:hidden" fill="currentColor"><path d="M9.172 16.242 12 13.414l2.828 2.828 1.414-1.414L13.414 12l2.828-2.828-1.414-1.414L12 10.586 9.172 7.758 7.758 9.172 10.586 12l-2.828 2.828z"></path><path d="M12 22c5.514 0 10-4.486 10-10S17.514 2 12 2 2 6.486 2 12s4.486 10 10 10zm0-18c4.411 0 8 3.589 8 8s-3.589 8-8 8-8-3.589-8-8 3.589-8 8-8z"></path></svg>
                    </span>
                    <span class="" v-else v-html="row[col.name] != null ? row[col.name] : ''"></span>
                </slot>
            </div>
            <slot name="cell-actions"></slot>
        </div>
    </td>
</template>
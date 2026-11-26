import { ref, computed } from 'vue';

export default function useTableCheckbox(dataRows, checkboxField) {
    const checkedValues = ref([]);

    const hasCheckedRows = computed(() => {
        return checkedValues.value.length;
    });

    const isCheckAll = computed({
        get() {
            return dataRows.value && dataRows.value.length > 0 ? dataRows.value.length == checkedValues.value.length : false;
        },
        set(value) {
            var selected = [];

            if (value) {
                dataRows.value.forEach(function (item) {
                    selected.push(item[checkboxField]);
                });
            }

            checkedValues.value = selected;
        }
    });

    const clearCheckedValues = () => {
        checkedValues.value = [];
    }

    const getCheckedValues = () => {
        return checkedValues.value;
    }

    return {
        checkedValues,
        hasCheckedRows,
        isCheckAll,
        clearCheckedValues,
        getCheckedValues,
    }
}
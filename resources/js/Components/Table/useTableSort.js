import { ref, computed } from 'vue';

export default function useTableSort(sort) {
    const currentSort = ref(sort ?? '');

    const getSortOrder = (field) => {

        if (currentSort.value === field ) {
            return 'asc';
        } else if (currentSort.value === `-${field}`) {
            return 'desc';
        }

        return '';
    }

    return {
        currentSort,
        getSortOrder,
    }
}
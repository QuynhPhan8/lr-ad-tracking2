<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    filter: {
        type: Object,
        required: true,
    },

    filterForm: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['removeFilter']);

let dataFilter = ref(props.filter);

const filterList = computed(() => {
    const result = [];

    for (const key in dataFilter.value) {
        if (!dataFilter.value[key]) continue;

        const filterItem = props.filterForm.find((x) => x.name === key);
        const value = dataFilter.value[key];
        const label = filterItem.label;
        const type = filterItem.type;
        const options = filterItem.options;

        // TODO: handle other type
        let text = '';
        switch (type) {
            case 'select':
            case 'select2': {
                let opt2 = options.find(x => x.value == value); // select2 dùng cho đối tượng có value và label
                text = opt2 ? opt2.label : value;
                break;
            }
            case 'checkbox':
                text = ''; // checkbox tại đơn hàng k cần hiện true false
                break;
            default:
                text = value;
                break;
        }

        result.push({
            key,
            label,
            text,
        })
    }

    return result;
});

</script>

<template>
    <div v-if="filterList.length > 0" class="flex flex-wrap gap-2">
        <div class="rounded-md items-center bg-sky-50 ring-sky-100 text-sky-700 text-[13px] ring-1 ring-inset px-2 py-0.5" v-for="(item) in filterList" :key="item.key">
            <span class="font-medium">{{ item.label }}: </span>
            <span>{{ item.text }}</span>
            <button type="button" class="ml-2 font-bold" @click="$emit('removeFilter', item.key)">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>
</template>
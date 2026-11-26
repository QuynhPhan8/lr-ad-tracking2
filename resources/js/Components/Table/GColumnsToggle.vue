<script setup>
import { ref, computed } from 'vue';
import GForm from '@/Components/GForms/GForm.vue';
import GCheckbox from '@/Components/GForms/GCheckbox.vue';
import GDropdown from '@/Components/GDropdown.vue';

const props = defineProps({
    columns: Object,
    modelValue: Array,
});

const emit = defineEmits(['update:modelValue']);

let disabledOptions = ref(props.modelValue.length == 1 ? props.modelValue : []);

const computedValue = computed({
    get() {
        return props.modelValue;
    },
    set(value) {
        //khi còn 1 cột thì không cho ẩn cột đó
        if (value.length == 1) {
            disabledOptions.value = value;
        } else {
            disabledOptions.value = [];
        }
        emit("update:modelValue", value);
    },
});

</script>

<template>
    <GDropdown align="left" hide-icon width="w-64" class="table-actions-dropdown" triggerClass="button dropdown-toggle icon-only">
        <template #trigger>
            <span v-tooltip :aria-label="__('table.columns_toggle')"><i class="bi bi-ui-checks-grid"></i></span>
        </template>
        <template #content>
            <GForm class="py-2 px-4 space-y-3 max-h-60 overflow-y-auto">
                <GCheckbox multiple bulkToggleable v-model="computedValue" :disabledOptions="disabledOptions" :options="columns"></GCheckbox>
            </GForm>
            <slot></slot>
        </template>
    </GDropdown>
</template>
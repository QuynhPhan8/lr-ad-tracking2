<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    search: { type: String },
    placeholder: { type: String}
});

const emit = defineEmits(['search']);

const currentSearch = ref(props.search);

const searchPlaceholder = computed(() => {
	return props.placeholder ? props.placeholder : __('Tìm kiếm');
});

function clearSearch()
{
    currentSearch.value = '';

    if (props.search) {
        emit('search', '');
    }
}

</script>

<template>
    <form class="table-search flex gap-2" @submit.prevent="$emit('search', currentSearch)">
        <input type="text" class="form-input" v-model="currentSearch" :placeholder="searchPlaceholder" @keyup.esc="clearSearch"/>
        <span v-if="!currentSearch" class="icon-search">
            <i class="bi bi-search"></i>
        </span>
        <button v-if="currentSearch" type="button" class="button-clear" @click.prevent="clearSearch">
            <i class="bi bi-x"></i>
        </button>
    </form>
</template>

<style>
    .table-search {
        --input-width: 100%;
        position: relative;
        width: var(--input-width);
    }

    .table-search .form-input {
        padding-right: 30px;
        width: 100%;
    }

    .table-search .button-clear,
    .table-search .icon-search {
        position: absolute;
        right: 0;
        height: 30px;
        width: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-search .button-clear {
        color: #0891b2;
        font-size: 24px;
    }

    .table-search .icon-search {
        color: #94a3b8;
    }

    @media (min-width: 767px) {
        .table-search {
            --input-width: 300px
        }
    }
</style>
<script>
export default {
    inheritAttrs: false,
}
</script>

<script setup>
import { computed } from 'vue';
import { nanoid } from 'nanoid';
import Multiselect from '@vueform/multiselect';
import GBadge from '@/Components/GBadge.vue';

const props = defineProps({
    modelValue: {
        type: [Array, String, Number, Object],
        required: false,
        default: '',
    },

    id: {
        type: String,
        default() {
            return `input-${nanoid(8)}`
        },
    },

    htmlLabel: {
        type: Boolean,
        default: false,
    },

    badgeLabel: {
        type: Boolean,
        default: false,
    },

    placeholder: {
        type: String
    },

    multiple: {
        type: Boolean,
        default: false,
    },

    autocomplete: {
        type: Boolean,
    },

    searchUrl: {
        type: String,
        default: '',
    },

    searchMin: {
        type: Number,
        default: 1
    },

    options: {
        type: [Array, Object, Function],
        default: [],
    },

    optionValue: {
        type: String,
        default: 'value',
    },

    optionLabel: {
        type: String,
        default: 'label'
    },

    creatable: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'searchCompleted', 'onOpen', 'onSelected', 'create']);

const proxySelected = computed({
    get() {
        return props.modelValue;
    },

    set(val) {
        emit("update:modelValue", val);
    },
});

const selectPlaceholder = computed(() => {

    if (props.placeholder) return props.placeholder;

    if (props.autocomplete) {
        return props.options.length ? __('Gõ để tìm kiếm thêm') : __('Gõ để tìm kiếm');
    }

    return '';
})

async function searchOptions(search)
{
    /** nếu không search và có default options thì lấy default options */
    if (!search?.trim().length && props.options.length) {
        return props.options;
    }

    const response = await axios.get(props.searchUrl, {
        params: { 'search': search },
    });

    emit('searchCompleted', response.data.data);
    return response.data.data;
}

const onSelected = (selectedOption) => {
    emit("onSelected", selectedOption);
}

const onOpen = (select$) => {

    /**
     * Autocomplete (resolve-on-load = false)
     *
     * hành vi mặc định của @vueform/multiselect:
     * - mới load trang: không có options
     * - gõ search: thực hiện hàm searchOptions để load options
     * - lần click mở select tiếp theo: hiện các options đã search trước đó
     *
     * hành vi mong muốn khi có default options (để có thể chọn ngay mà không cần search):
     * - mới load trang: hiện default options
     * - gõ search: search options
     * - lần click mở tiếp theo:
     *   + nếu đang có lựa chọn: hiện options đã search trước đó
     *   + nếu không có lựa chọn: hiện default options
     */

    /**
     *  ở chế độ autocomplete, khi chưa chọn và có default options
     * resolveOptions() -> chạy hàm searchOptions() -> trong này có gán default options
     * */
    if (props.autocomplete && !select$.hasSelected && props.options.length) {
        select$.resolveOptions();
    }

    emit('onOpen', select$);
}

const searchable = computed(() => !props.autocomplete);

</script>

<style src="@vueform/multiselect/themes/default.css"></style>

<template>

    <div class="flex space-x-1 mt-1">
        <multiselect
            :id="id"
            v-bind="{ ...$attrs, class: null }"
            v-model="proxySelected"
            autocomplete="off"
            :mode="multiple ? 'tags' : 'single'"
            :placeholder="selectPlaceholder"
            :value-prop="optionValue"
            :label="optionLabel"
            :close-on-select="!multiple"
            :filter-results="autocomplete ? false : true"
            :min-chars="searchMin"
            :resolve-on-load="false"
            :object="autocomplete"
            :searchable="true"
            :delay="autocomplete ? 400 : -1"
            :options="autocomplete ? searchOptions : options"
            :no-options-text="autocomplete ? __('general.select_no_options_autocomplete') : __('general.select_no_options')"
            :no-results-text="__('general.select_no_results')"
            :classes="{
                tag: 'bg-slate-100 text-gray-800 border border-slate-200 py-0.5 pl-2 rounded mr-1 mb-1 flex items-center whitespace-nowrap min-w-0'
            }"
            @select="onSelected"
            @open="onOpen"
        >
            <template #option="{ option }">
                <slot name="option" v-bind="option">
                    <span v-if="htmlLabel" v-html="option[optionLabel]"></span>
                    <GBadge v-else-if="badgeLabel" :color="option.color">{{ option[optionLabel] }}</GBadge>
                    <span v-else>{{ option[optionLabel] }}</span>
                </slot>
            </template>
            <template #singlelabel="{ value }">
                <div class="multiselect-single-label">
                    <slot name="selected-option" v-bind="value">
                        <span class="multiselect-single-label-text" v-if="htmlLabel" v-html="value[optionLabel]"></span>
                        <GBadge class="multiselect-single-label-text" v-else-if="badgeLabel" :color="value.color">{{ value[optionLabel] }}</GBadge>
                        <span class="multiselect-single-label-text" v-else>{{ value[optionLabel] }}</span>
                    </slot>
                </div>

            </template>
        </multiselect>
        <button v-if="creatable"
            class="button button-addon w-10 inline-flex items-center justify-center bg-white"
            :title="__('Tạo mới')"
            @click.prevent="$emit('create')"
        >
            <i class="bi bi-plus-lg text-lg"></i>
        </button>
    </div>
</template>
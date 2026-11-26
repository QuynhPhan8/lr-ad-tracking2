<script setup>
import { onMounted, ref, inject, useAttrs, computed, watch, onBeforeUnmount  } from 'vue';
import { usePage } from '@inertiajs/vue3'
import confirmDatePlugin from 'flatpickr/dist/plugins/confirmDate/confirmDate';
import { Vietnamese } from "flatpickr/dist/l10n/vn.js"
import flatpickr from "flatpickr";
import 'flatpickr/dist/flatpickr.min.css';
// import 'flatpickr/dist/themes/dark.css';
import 'flatpickr/dist/plugins/confirmDate/confirmDate.css';

defineOptions({
    inheritAttrs: false
})

const props = defineProps({
    modelValue: [String, Number],
    hasAddon: Boolean,
    enableTime: {
        type: Boolean,
        default: false,
    },
});

const attrs = useAttrs();
const page = usePage();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

defineEmits(['update:modelValue']);

const input = ref(null);
const datepickerElement = ref(null);
let datepicker = ref(null);

watch(() => props.modelValue, () => {
    if(datepicker.value) {
        datepicker.value.setDate(props.modelValue, true);
    }
});

onMounted(() => {
    if (datepicker.value) return;

    Vietnamese.months = {
        shorthand: [
            "Th1",
            "Th2",
            "Th3",
            "Th4",
            "Th5",
            "Th6",
            "Th7",
            "Th8",
            "Th9",
            "Th10",
            "Th11",
            "Th12",
        ],
        longhand: [
            "Tháng 1",
            "Tháng 2",
            "Tháng 3",
            "Tháng 4",
            "Tháng 5",
            "Tháng 6",
            "Tháng 7",
            "Tháng 8",
            "Tháng 9",
            "Tháng 10",
            "Tháng 11",
            "Tháng 12",
        ],
    };

    const datepickerOptions = {
        enableTime: props.enableTime,
        plugins: [new confirmDatePlugin({})], //hiện nút OK để chọn ngày
        wrap: true, // wrap input + icon in a div
        altInput: true,
        altFormat: "d/m/Y",
        dateFormat: "Y-m-d",
        disableMobile: true,
    };

    if (page.props.locale == 'vi') {
        datepickerOptions.locale = Vietnamese;
    }

    if (props.enableTime) {
        datepickerOptions.altFormat = "d/m/Y H:i";
        datepickerOptions.dateFormat = "Y-m-d H:i";
    }

    if (!datepicker.value) {
        datepicker.value = flatpickr(datepickerElement.value, datepickerOptions);
    }
});

onBeforeUnmount(() => {
    if (datepicker.value) {
        datepicker.value.destroy();
        datepicker.value = null;
    }
})
</script>

<template>
    <div ref="datepickerElement" class="relative flatpickr flatpickr-input-wrapper" v-if="! hasAddon">
        <input
            ref="input"
            data-input
            type="text"
            class="form-input"
            :value="modelValue"
            v-bind="{ ...$attrs }"
            :required="required"
            @input="$emit('update:modelValue', $event.target.value)"
        >
        <div class="form-input-icon cursor-pointer input-button" data-toggle>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" /></svg>
        </div>
    </div>
    <div v-else class="relative input-group" :class="$attrs.class">
        <div class="input-addon" v-if="!! $slots.before">
            <slot name="before"></slot>
        </div>
        <div ref="datepickerElement" class="relative flatpickr-input-wrapper">
            <input
                ref="input"
                data-input
                class="form-input"
                :value="modelValue"
                v-bind="{ ...$attrs }"
                :required="required"
                @input="$emit('update:modelValue', $event.target.value)"
            >
            <div class="form-input-icon cursor-pointer input-button" data-toggle>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" /></svg>
            </div>
        </div>
        <div class="input-addon" v-if="!! $slots.after">
            <slot name="after"></slot>
        </div>
    </div>
</template>
<style>
.flatpickr-calendar .flatpickr-months {
    border-bottom: 1px solid #efefef;
    margin-bottom: 10px;
}
.flatpickr-calendar .flatpickr-months .flatpickr-month {
    height: 44px;
    /* display: flex;
    align-items: center; */
}
.flatpickr-calendar .flatpickr-current-month {
    font-size: 1rem;
}
.flatpickr-calendar .flatpickr-day.today {
    border-color: transparent;
    background: #f3f4f6;
}
.flatpickr-calendar .flatpickr-day.today:hover,
.flatpickr-calendar .flatpickr-day.today:focus {
    color: inherit;
}
.flatpickr-calendar span.flatpickr-weekday {
    color: #3b82f6;
    font-size: 1rem;
}
.flatpickr-calendar span.flatpickr-weekday:nth-child(7n) {
    color: #ea580c;
}
.flatpickr-calendar .flatpickr-day:nth-child(7n) {
    color: #ea580c;
}
.flatpickr-calendar .flatpickr-day.prevMonthDay:nth-child(7n),
.flatpickr-calendar .flatpickr-day.nextMonthDay:nth-child(7n) {
    color: #fed7aa;
}
</style>
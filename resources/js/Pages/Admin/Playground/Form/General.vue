<script setup>
import { ref, computed } from 'vue';

import GField from '@/Components/GForms/GField.vue';
import GTextInput from '@/Components/GForms/GTextInput.vue';
import GDateInput from '@/Components/GForms/GDateInput.vue';
import GColorInput from '@/Components/GForms/GColorInput.vue';
import GColorPicker from '@/Components/GForms/GColorPicker.vue';
import GSwitch from '@/Components/GForms/GSwitch.vue';
import GNumberInput from '@/Components/GForms/GNumberInput.vue';
import GDatepicker from '@/Components/GForms/GDatepicker.vue';


const props = defineProps({
    form: Object,
})

function onSwitchChange(e) {
    console.log(e);
}

</script>

<template>
    <GField label="First name" for="first_name" required :error="form.errors.first_name" description="Tên khách hàng">
        <GTextInput id="first_name" placeholder="Tên khách hàng" v-model="form.first_name" />
    </GField>

    <GField label="Last name" for="last_name" required>
        <GTextInput id="last_name" v-model="form.last_name" />
    </GField>

    <GField label="Switcher" for="switch">
        <GSwitch id="switch" v-model="form.switch" label="Check this switch"
            @change="onSwitchChange"
        />
    </GField>

    <GField label="Email" for="email" required>
        <GTextInput id="email" type="email" v-model="form.email" has-addon>
            <template #before>
                Hello world
            </template>
            <template #after>
                Hello world
            </template>
        </GTextInput>
    </GField>

    <GField label="Amount" for="amount" required>
        <GNumberInput id="amount" type="amount" v-model="form.amount" has-addon>
            <template #before> $ </template>
            <template #after> ₫ </template>
        </GNumberInput>
    </GField>

    <GField class="form-sm" label="Phone" for="phone" required description="This is form-sm">
        <GTextInput id="phone" type="tel" v-model="form.phone" has-addon>
            <template #before><i class="bi bi-telephone"></i></template>
        </GTextInput>
    </GField>

    <div class="grid grid-cols-2 gap-4">
        <GField label="Date" for="date" required>
            <GTextInput id="date" type="date" v-model="form.date" />
        </GField>

        <GField label="Month" for="month" required>
            <GTextInput id="month" type="month" v-model="form.month" />
        </GField>

        <GField label="Time" for="time" required>
            <GTextInput id="time" type="time" v-model="form.time" />
        </GField>

        <GField label="Datetime" for="datetime" required>
            <GTextInput id="datetime" type="datetime-local" v-model="form.datetime" />
        </GField>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <GField label="Date" for="date" required>
            <GDateInput id="date" mode="date" v-model="form.date" />
        </GField>

        <GField label="Month" for="month" required>
            <GDateInput id="month" mode="month" v-model="form.month" />
        </GField>

        <GField label="Time" for="time" required>
            <GDateInput id="time" mode="time" v-model="form.time" />
        </GField>

        <GField label="Datetime" for="datetime" required>
            <GDateInput id="datetime" mode="datetime" v-model="form.datetime" />
        </GField>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <GField label="Date" for="date" required>
            <GDatepicker id="date" v-model="form.date" />
        </GField>
        <GField label="Datetime" for="datetime" required>
            <GDatepicker id="datetime" enable-time v-model="form.datetime" />
        </GField>
    </div>

    <GField label="Color" for="color" required>
        <GColorInput id="color" v-model="form.color" />
    </GField>

    <GField label="Bg Color" required>
        <GColorInput v-model="form.bg_color" />
    </GField>

    <GField label="Color" for="color" required>
        <GColorPicker id="color" v-model="form.color" />
    </GField>

    <GField label="Bg Color" required>
        <GColorPicker v-model="form.bg_color" />
    </GField>
</template>
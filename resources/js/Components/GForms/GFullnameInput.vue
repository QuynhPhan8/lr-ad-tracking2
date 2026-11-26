<script setup>
import { computed, ref } from 'vue';
import GField from './GField.vue';

const props = defineProps({
    firstNameError: String,
    lastNameError: String,
    required: Boolean,
    id: String,
});

const firstName = defineModel('firstName');
const lastName = defineModel('lastName');

const hasFirstNameError = computed(() => props.firstNameError != null && props.firstNameError.length > 0);
const hasLastNameError = computed(() => props.lastNameError != null && props.lastNameError.length > 0);

const firstNameId = computed(() => props.id ? props.id + '_first_name': 'first_name');
const lastNameId = computed(() => props.id ? props.id + '_last_name': 'last_name');

</script>

<template>
    <div class="space-y-1 w-full">
        <div class="flex space-x-2 w-full">
            <GField :label="__('Họ và chữ lót')" :for="lastNameId" class="grow" :required="required">
                <input class="form-input" :id="lastNameId" v-model="lastName" :required="required" />
            </GField>
            <GField :label="__('Tên')" :for="firstNameId" class="w-28" :required="required">
                <input class="form-input" :id="firstNameId" v-model="firstName" :required="required" />
            </GField>
        </div>
        <div class="first-letter:uppercase text-red-600" v-if="hasLastNameError">
            {{ lastNameError }}
        </div>
        <div class="first-letter:uppercase text-red-600" v-if="hasFirstNameError">
            {{ firstNameError }}
        </div>
    </div>
</template>

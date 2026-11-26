<script setup>
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import GOffcanvas from '@/Components/GOffcanvas.vue';
import GDivider from '@/Components/GDivider.vue';
import GTextarea from '@/Components/GForms/GTextarea.vue';

const props = defineProps({
    item: Object,
});

const emit = defineEmits(["close", 'saved']);

const mode = ref('view');

const formData = computed(() => {
    return {
        id: props.item?.id,
        ten: props.item?.ten,
        ngay_tiep_nhan: props.item?.ngay_tiep_nhan,
        ghi_chu: props.item?.ghi_chu,
    }
});

const form = useForm(formData.value);

function close() {
    emit('close');
}

function submit() {
    form.put(route('backend.khachhangtuvan.quick_update', { item: form.id }, {
        ...form
    }), {
        onSuccess: () => {
            emit('close');
            form.defaults(props.item);
            form.reset();
        }
    });
}

watch(formData, (val) => {
    form.defaults(val);
    form.reset();
    mode.value = 'view';
});
</script>

<template>
    <GOffcanvas ref="offcanvas" :open="open" @close="close" size="lg">
        <template #header v-if="item">
            <h3 class="offcanvas-header">{{ form.ten }}</h3>
            <GDivider padding="py-6" />
        </template>
        <template #content v-if="item">
            <section class="preview-section">
                <h4>
                    <span>{{ __('Ghi chú') }} #{{ item.id }}</span>
                </h4>
                <GForm @submit="submit">
                    <GField :label="__('Ghi chú')">
                        <GTextarea v-model="form.ghi_chu" style="height: 500px;" />
                    </GField>

                    <div class="space-x-2">
                        <button type="submit" :disabled="form.processing" class="button is-primary">{{ __('Lưu lại')
                            }}</button>
                        <button class="button" :disabled="form.processing" @click.prevent="close">{{ __('Huỷ')
                            }}</button>
                    </div>
                </GForm>
            </section>

        </template>
    </GOffcanvas>
</template>

<style>
.preview-section {
    padding-left: 24px;
    padding-right: 24px;
}

.preview-section h4 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 0.5rem;
    color: #334155;
}

.preview-section .info {
    margin-bottom: 16px;
}

.preview-section .info:last-child {
    margin-bottom: 0;
}
</style>
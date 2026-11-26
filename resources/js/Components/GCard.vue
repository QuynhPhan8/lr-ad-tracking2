<script setup>
    defineProps(['headerClass', 'bodyClass', 'footerClass']);
</script>

<template>
    <div class="block rounded-lg shadow-lg bg-white">
        <div class="card-header" :class="headerClass" v-if="!!$slots.header">
            <slot name="header"></slot>
        </div>
        <div class="card-body p-6 space-y-1" :class="bodyClass">
            <div class="flex flex-wrap justify-between items-center pb-4" v-if="!!$slots.title || !!$slots.toolbar">
                <h5 v-if="!!$slots.title" class="text-heading text-xl leading-tight font-semibold mr-4">
                    <slot name="title"></slot>
                </h5>
                <slot name="title-after"></slot>
                <div class="ml-auto">
                    <slot name="toolbar"></slot>
                </div>
            </div>

            <slot></slot>
        </div>
        <div class="card-footer" :class="footerClass" v-if="!!$slots.footer">
            <slot name="footer"></slot>
        </div>
    </div>
</template>
<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AdminLayout.vue';
import GDivider from '@/Components/GDivider.vue';
import Alert from './Components/Alert.vue';
import Badge from './Components/Badge.vue';
import ModalPopup from './Components/ModalPopup.vue';
import DemoDropdown from './Components/DemoDropdown.vue';
import Buttons from './Components/Buttons.vue';
import OffCanvas from './Components/OffCanvas.vue';
import Avatars from './Components/Avatars.vue';

const title = "UI components";

</script>

<template>
    <AppLayout :title="title">
        <GCard>
            <template #title>This is a card</template>
            <div>Lorem ipsum dolor sit amet consectetur adipisicing elit. <span v-tooltip aria-label="This is tooltip">Voluptatum laboriosam</span> placeat illum iure soluta excepturi, possimus quas atque officia adipisci minus facere error magnam quam ipsa autem perferendis ipsam voluptate.</div>

            <GDivider />

            <Avatars />

            <GDivider />

            <DemoDropdown />

            <GDivider />

            <Alert />

            <GDivider />

            <Badge />

            <GDivider />

            <Buttons />

            <GDivider />

            <ModalPopup />

            <GDivider />

            <OffCanvas />

        </GCard>
    </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';

import GModalDialog from '@/Components/GModalDialog.vue';
import GModalImage from '@/Components/GModalImage.vue';
import GDialog from '@/Components/GDialog.vue';

const openModal1 = ref(false);
const openModalImage= ref(false);
const nativeDialog = ref(null);

</script>

<template>
    <h3 class="text-xl font-bold mb-4">Modal</h3>
    <button type="button" class="button is-primary" @click="openModal1 = true">Open modal 1</button>
    <button type="button" class="button is-primary ml-2" @click="openModalImage= true">Open modal image</button>
    <button type="button" class="button is-primary ml-2" @click="nativeDialog.showModal()">Native dialog</button>

    <GModalDialog :show="openModal1" @close="openModal1 = false">
        <template #title>Modal 1</template>
        <template #content>
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro alias libero corrupti quidem officiis vel, hic atque itaque! Repellat, quisquam consectetur quod earum iusto a soluta? Unde dolorem quod magnam.
        </template>
        <template #footer>
            <button type="button" class="button" @click="openModal1 = false">Close</button>
        </template>
    </GModalDialog>

    <GModalImage :show="openModalImage" @close="openModalImage= false">
        <img :src="asset_path('img/messages-1.jpg')" />
    </GModalImage>

    <GDialog ref="nativeDialog">
        <template #title>Modal Native dialog</template>
        <template #content>
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Porro alias libero corrupti quidem officiis vel, hic atque itaque! Repellat, quisquam consectetur quod earum iusto a soluta? Unde dolorem quod magnam.
        </template>
        <template #footer>
            <button type="button" class="button" @click="nativeDialog.close()">Close</button>
        </template>
    </GDialog>
</template>

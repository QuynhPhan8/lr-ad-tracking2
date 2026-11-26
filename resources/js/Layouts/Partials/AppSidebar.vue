<script setup>

import { computed, onMounted, onUnmounted, ref } from "vue";
import { usePage } from '@inertiajs/vue3';
import SidebarItem from "./SidebarItem.vue";
import AppLogo from '@/Components/AppLogo.vue';

const menu = usePage().props.appMenu;
const sidebarBackdrop = ref(null);

function closeSidebar() {
	document.body.classList.toggle('toggle-sidebar');
}

onMounted(() => {
	// console.log('sidebar', $page);
});

</script>

<template>
	<div class="sidebar__backdrop fixed inset-0 transition duration-500 bg-gray-950/75" @click="closeSidebar" ref="sidebarBackdrop"></div>
	<aside id="sidebar" class="sidebar">

		<ul class="space-y-1 px-2 py-6" id="sidebar-nav">

			<template v-for="(item, index) in menu" :key="index">
				<SidebarItem :menuItem="item"></SidebarItem>
			</template>

		</ul>

	</aside><!-- End Sidebar-->
</template>

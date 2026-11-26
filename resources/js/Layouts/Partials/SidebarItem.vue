<script setup>
import { ref, reactive } from 'vue';
import SidebarNavLink from './SidebarNavLink.vue';

const props = defineProps({
	menuItem: {
		type: Object
	},
});

const open = ref(props.menuItem.isActive);

const beforeEnter = (el) => {
	el.style.maxHeight = `0px`;
};
const enter = (el) => {
	el.style.maxHeight = `${el.scrollHeight}px`;
};
const beforeLeave = (el) => {
	el.style.maxHeight = `${el.scrollHeight}px`;
};
const leave = (el) => {
	el.style.maxHeight = `0px`;
}

</script>
<template>
	<li class="sidebar-menu__item" v-if="menuItem.children && menuItem.children.length > 0">
		<SidebarNavLink href="#" is-normal :active="menuItem.isActive" :level="0" @click.prevent="open = !open">
			<i :class="menuItem.icon ?? 'bi bi-grid'"></i>
			<span class="flex-1 ml-3 whitespace-nowrap">{{ menuItem.title }}</span>
			<i class="bi bi-chevron-down ms-auto transition" :class="{ 'rotate-180' : open }"></i>
		</SidebarNavLink>

		<transition @before-enter="beforeEnter" @enter="enter" @before-leave="beforeLeave" @leave="leave">
			<div v-show="open" class="overflow-hidden transition-all duration-200 mt-1">
				<ul class="sidebar-menu__sub-menu">
					<li class="sidebar-menu__item" v-for="(cItem, cIndex) in menuItem.children" :key="'c' + cIndex">
						<SidebarNavLink :href="cItem.url" :is-normal="!cItem.inertia" :active="cItem.isActive" :level="1">
							<i class="text-[6px]"
								:class="cItem.icon ? cItem.icon : 'bi bi-circle'"></i>
							<span class="flex-1 ml-3 whitespace-nowrap">{{ cItem.title }}</span>
						</SidebarNavLink>
					</li>
				</ul>
			</div>
		</transition>
	</li>
	<li class="sidebar-menu__item" v-else-if="!menuItem.nolink">
		<SidebarNavLink :href="menuItem.url"
			:is-normal="!menuItem.inertia"
			:active="menuItem.isActive"
			:level="0"
		>
			<i :class="menuItem.icon ? menuItem.icon : 'bi bi-grid'"></i>
			<span class="flex-1 ml-3 whitespace-nowrap">{{ menuItem.title }}</span>
		</SidebarNavLink>
	</li>

</template>
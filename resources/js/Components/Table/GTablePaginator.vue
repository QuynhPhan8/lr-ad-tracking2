<script setup>

import { computed} from 'vue'

const props = defineProps({
	totalPages: {
		type: Number,
		default: 0,
	},
	totalRows: {
		type: Number,
		default: 0,
	},
	pageSize: {
		type: Number,
		default: 0,
	},
	pageRange: {
		type: Number,
		default: 5
	},
	current: {
		type: Number,
		default: 1,
	},
	pageName: {
		type: String,
		default: 'page'
	},
	showFirstLast: {
		type: Boolean,
		default: true,
	},
	showPrevNext: {
		type: Boolean,
		default: true,
	},
	firstLabel: {
		type: String,
		default: ''
	},
	lastLabel: {
		type: String,
		default: null
	},
	prevLabel: {
		type: String,
		default: null
	},
	nextLabel: {
		type: String,
		default: null
	},
	pagingInfoText: {
		type: String,
		default: ''
	},
	showInfoText: {
		type: Boolean,
		default: true,
	},
});

defineEmits(['changePage']);

const defaultPagingInfoText = __("table.paging_info");

const computedPagingInfoText = computed(() => {
	let fromRecord = (props.current - 1) * props.pageSize + 1;
	let toRecord = props.current * props.pageSize;
	toRecord = toRecord > props.totalRows ? props.totalRows : toRecord;

	let infoText = props.pagingInfoText ? props.pagingInfoText : defaultPagingInfoText;

	if (infoText) {
		return stringFormat(
			infoText,
			fromRecord,
			toRecord,
			props.totalRows
		);
	}

	return '';
});

const prevPage = computed(() => props.current - 1 < 1 ? 1 : props.current - 1);
const nextPage = computed(() => props.current + 1 > props.totalPages ? props.totalPages : props.current + 1);
const pages = computed(() => {
	let pages = [];
	const { totalPages, pageRange, current } = props;
	let start = 1;
	let end = 1;

	if ( totalPages <= pageRange) {
		end = totalPages;
	} else {
		let pad = Math.ceil(pageRange / 2);

		if ( current - pad <= 0 ) {
			start = 1;
			end = start + pageRange - 1;
		} else {
			end = current + pad;
			if ( end >= totalPages ) {
				end = totalPages;
			}
			start = end - pageRange;
		}
	}

	if ( start > 1) {
		pages.push(0);
	}

	for ( let i = start; i <= end; i++ ){
		pages.push(i);
	}

	if ( end < totalPages ) {
		pages.push(0);
	}

	return pages;
});

const stringFormat = (template, ...args) => {
	return template.replace(/{(\d+)}/g, function (match, number) {
		return typeof args[number] != "undefined"
			? args[number]
			: match;
	});
};

</script>

<template>
	<nav class="pager-wrapper">
		<div v-if="showInfoText && totalRows > 0" role="status" class="pager-info">
			{{ computedPagingInfoText }}
		</div>
		<div v-if="totalPages > 1" class="pager-pages">
			<span v-if="showFirstLast" class="pager-item">
				<a href="#1" class="pager-link" :title="__('table.label.first')" @click.prevent="$emit('changePage', 1)">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-bar-left" viewBox="0 0 16 16">
					<path  d="M11.854 3.646a.5.5 0 0 1 0 .708L8.207 8l3.647 3.646a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 0 1 .708 0zM4.5 1a.5.5 0 0 0-.5.5v13a.5.5 0 0 0 1 0v-13a.5.5 0 0 0-.5-.5z"/>
					</svg> <span v-if="firstLabel">{{ firstLabel }}</span>
				</a>
			</span>

			<span v-if="showPrevNext" class="pager-item" :class="[ current == 1 ? 'disabled' : '' ]">
				<a :href="'#' + prevPage" class="pager-link" :class="{ 'pointer-events-none' : current == 1 }" :title="__('table.label.prev')" @click.prevent="$emit('changePage', prevPage)">
					<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
						<path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
					</svg> <span v-if="prevLabel">{{ prevLabel }}</span>
				</a>
			</span>

			<span
				v-for="page in pages"
				v-bind:key="page"
				class="pager-item"
				:class="{ 'active' : page == current }"
			>
				<span
					v-if="page == 0"
					class="pager-link"
				>...</span>
				<span
					v-else-if="page == current"
					class="pager-link"
					v-html="page"
				/>
				<a
					v-else
					:data-page="page"
					class="pager-link"
					:href="'#' + page"
					v-html="page"
					@click.prevent="$emit('changePage', page)"
				/>
			</span>

			<span v-if="showPrevNext" class="pager-item" :class="[ current == totalPages ? 'disabled' : '' ]">
				<a :href="'#' + nextPage" class="pager-link" :class="{ 'pointer-events-none' : current == totalPages }" :title="__('table.label.next')" @click.prevent="$emit('changePage', nextPage)">
					<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
						<path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
					</svg> <span v-if="nextLabel">{{ nextLabel }}</span>
				</a>
			</span>

			<span v-if="showFirstLast" class="pager-item">
				<a :href="'#' + totalPages" class="pager-link" :title="__('table.label.last')" @click.prevent="$emit('changePage', totalPages)">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-bar-right" viewBox="0 0 16 16">
						<path fill-rule="evenodd" d="M4.146 3.646a.5.5 0 0 0 0 .708L7.793 8l-3.647 3.646a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708 0zM11.5 1a.5.5 0 0 1 .5.5v13a.5.5 0 0 1-1 0v-13a.5.5 0 0 1 .5-.5z"/>
					</svg> <span v-if="lastLabel">{{ lastLabel }}</span>
				</a>
			</span>
		</div>
	</nav>
</template>

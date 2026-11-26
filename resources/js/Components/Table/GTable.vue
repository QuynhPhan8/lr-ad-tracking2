<script setup>
import { ref, useTemplateRef, computed, onMounted, useSlots, shallowRef, watch, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';

import GDropdown from '@/Components/GDropdown.vue';
import GTablePaginator from './GTablePaginator.vue';
import GTableTh from './GTableTh.vue';
import GTableTd from './GTableTd.vue';
import GTableTdDetails from './GTableTdDetails.vue';
import GTableFilter from './GTableFilter.vue';
import GColumnsToggle from './GColumnsToggle.vue';
import GTableAppliedFilters from './GTableAppliedFilters.vue';
import GTableAppliedSorts from './GTableAppliedSorts.vue';
import GTableAppliedSearch from './GTableAppliedSearch.vue';
import GTableSearch from './GTableSearch.vue';
import GTableFooter from './GTableFooter.vue';

import tableProps from './tableProps';
import useTableQuery  from './useTableQuery';
import useTableColumns from './useTableColumns';
import useTableSort from './useTableSort';
import useTableCheckbox from './useTableCheckbox';
import useTableResponsive from './useTableResponsive';
import useStickyHeader from './useStickyHeader';
import makeColumnsSticky from './makeColumnsSticky';

const props = defineProps(tableProps);
const emit = defineEmits(['doSort', 'changePage', 'doFilter', 'clearFilter', 'doSearch', 'clearFiltersAndSort']);
const slots = useSlots();

const table = useTemplateRef('table');
const tableWrapper = useTemplateRef('tableWrapper');
const stickyHeaderWrapper = useTemplateRef('stickyHeaderWrapper');

/**
 * shallowRef() is typically used for performance optimizations of large data structures, or integration with external state management systems.
 * see https://vuejs.org/api/reactivity-advanced.html#shallowref
 *
 * khi load data bằng ajax mà không phải inertia thì props không được cập nhật rows mới
 * nên cần ref để cập nhật rows sau khi load data bằng ajax
*/
let dataRows = shallowRef(props.rows);
let dataPagination = shallowRef(props.pagination);

watch(() => props.rows, (newValue, oldValue) => {
	dataRows.value = newValue;
});

watch(() => props.pagination, (newValue, oldValue) => {
	dataPagination.value = newValue;
});

function cellSlotName(col) {
	return 'cell-' + col.name;
}

function footerCellSlotName(col) {
	return 'footer-' + col.name;
}

const isLoading = ref(false);

const { screenSize, openDetail } = useTableResponsive();

/**
 * Khởi tạo đối tượng filter fields:
 * - Khi chưa filter hoặc filter một phần trong filter form
 * thì props.filter không có đủ số property như trong form.
 * Để tránh bị lỗi khi xử lý filter thì tạo thêm các property còn thiếu so với form
 * cho đối tượng filter fields.
 */
const filterFields = props.filter ?? {};
props.filterForm.forEach((item) => {
	if (!filterFields.hasOwnProperty(item.name)) {
		filterFields[item.name] = null;
	}
});

const { currentSort, getSortOrder } = useTableSort(props.sort);

const tableQuery = useTableQuery({
	fields: filterFields,
    sort: props.sort,
    schema: props.filterForm,
	pageName: props.pagination.pageName,
	filterName: props.filterName,
	sortName: props.sortName,
	searchName: props.searchName,
	searchValue: props.searchValue,
});

/** Checkboxes Column */
const {
	checkedValues,
	hasCheckedRows,
	isCheckAll,
	clearCheckedValues,
	getCheckedValues
} = useTableCheckbox(dataRows, props.checkboxField);

/**
 * TODO
 * - Ẩn hiện cột: lưu lại list ẩn/hiện khi load lại trang
 */
const {
	visibleColumns,
	columnOptions,
	hasStickyColumns,
	columnsCountOnMobile,
	compColumns
} = useTableColumns(props, screenSize, table, stickyHeaderWrapper);

const compVisibleColumns = computed(() => {
	return compColumns.value.filter((x) => x.visible);
})

/*---------- Xử lý sticky header ---------- */
useStickyHeader(props, visibleColumns, stickyHeaderWrapper, tableWrapper, table, screenSize);

//#region ---------- Computed ----------

const hasToolbar = computed(() => {
	return props.filterForm?.length > 0 || !! slots.toolbarLeft || !! slots.toolbarRight || !! slots.toolbarBulkActions || props.hasSearch;
});

const hasPager = computed(() => {
	return props.pagination?.totalPages >= 1;
});

const computedTableClass = computed(() => {
	let className = ' ';

	className += props.tableClass;

	if (props.stickyHeader) {
		className += ' has-sticky-header';
	}

	if (hasStickyColumns.value) {
		className += ' has-sticky-columns';
	}

	if(isLoading.value) {
		className += ' is-loading';
	}

	return className;
});

const showFiltering = computed(() => {
	return tableQuery.isFiltering() || currentSort.value || props.searchValue;
});

//#endregion

//#region /*---------- Sort ---------- */

function doSort(sort) {
	tableQuery.sort = sort;

	if (props.pageUrl) {
		pageLoadData(1);
	} else if (props.ajaxUrl) {
		ajaxLoadData(1);
	}

	emit('doSort', sort);
}

//#endregion

//#region /*---------- Change page ---------- */

function onChangePage(page) {
	let header = document.getElementById('header');
	window.scroll({
		top: table.value.offsetTop - header.offsetHeight,
		left: 0,
		behavior: 'smooth'
	});

	if (props.pageUrl) {
		pageLoadData(page);
	} else if (props.ajaxUrl) {
		ajaxLoadData(page);
	}

	emit('changePage', page);
}

//#endregion

//#region /*---------- Filter & Search ---------- */

const onSearch = (search) => {
	tableQuery.setSearch(search);
	if (props.pageUrl) {
		pageLoadData(1);
	} else if (props.ajaxUrl) {
		ajaxLoadData(1);
	}
	emit('doSearch', search);
}

const onRemoveFilter = (fieldName) => {
	props.filter[fieldName] = null;
	if (props.pageUrl) {
		pageLoadData(1);
	} else if (props.ajaxUrl) {
		ajaxLoadData(1);
	}
	emit('doFilter', props.filter);
}

const onSubmitFilter = (e) => {
	tableQuery.setFilter(e.value);
	if (props.pageUrl) {
		pageLoadData(1);
	} else if (props.ajaxUrl) {
		ajaxLoadData(1);
	}
	emit('doFilter', e);
}

const onClearFilter = () => {
	if (tableQuery.isFiltering()) {
        tableQuery.clearFilter();

        if (props.pageUrl) {
			pageLoadData(1);
		} else if (props.ajaxUrl) {
			ajaxLoadData(1);
		}
    }
	emit('clearFilter');
}

const clearFiltersAndSort = () => {
	if (showFiltering.value) {
        tableQuery.clearFilter();
		tableQuery.sort = '';
		tableQuery.setSearch('');

        if (props.pageUrl) {
			pageLoadData(1);
		} else if (props.ajaxUrl) {
			ajaxLoadData(1);
		}
    }
	emit('clearFiltersAndSort');
}
//#endregion

//#region /*---------- Load data ---------- */

function pageLoadData(pageIndex) {
	let data = tableQuery.data(pageIndex);
    router.visit(props.pageUrl, {
        only: props.pageLoadOnly ?? [],
        method: 'get',
        data: data,
        onStart: () => {
            isLoading.value = true;
        },
        onFinish: () => {
            isLoading.value = false;
        },
    });
}

function ajaxLoadData(pageIndex) {
	let data = tableQuery.data(pageIndex);
	isLoading.value = true;

    window.axios.get(props.ajaxUrl, {
        params: data,
    })
	.then(function (response) {
		const data = response.data;
		dataRows.value = data.rows;
		dataPagination.value = data.pagination;
	})
	.catch(function (error) {
		ToastError(error.response.data.message);
	})
	.finally(function () {
		isLoading.value = false;
	});
}

//#endregion

watch(visibleColumns, async (newValue, oldValue) => {
	await nextTick();
	if (hasStickyColumns) {
		makeColumnsSticky(table, stickyHeaderWrapper, props.stickyHeader);
	}
});

onMounted(async () => {
	tableWrapper.value.addEventListener('scroll', (e) => {
		if (e.target.scrollLeft > 0) {
			e.target.classList.add('scrolling');
		} else {
			e.target.classList.remove('scrolling');
		}

		/** trong trường hợp table dài có scroll ngang, khi scroll ở table gốc thì scroll luôn sticky header */
		if (props.stickyHeader) {
			stickyHeaderWrapper.value.scrollLeft = e.target.scrollLeft;

			if (e.target.scrollLeft > 0) {
				stickyHeaderWrapper.value.classList.add('scrolling');
			} else {
				stickyHeaderWrapper.value.classList.remove('scrolling');
			}
		}
	});

	if (hasStickyColumns) {
		await nextTick();
		makeColumnsSticky(table, stickyHeaderWrapper, props.stickyHeader);
	}
});

function getLoadingState() {
	return isLoading.value;
}

function setLoadingState(value) {
	isLoading.value = value;
}

defineExpose({
	getCheckedValues,
	clearCheckedValues,
	setLoadingState,
	getLoadingState
});
</script>

<template>
	<div class="my-table" :class="{ 'table-responsive' : tableResponsive }" v-cloak>
		<!-- Quick links -->
		<div v-if="views?.length" class="mb-3 table-quick-links">
			<Link v-for="(link, index) in views" :key="index" :href="link.url" :class="{ 'active': link.active }">{{ link.viewTitle }}</Link>
		</div>

		<!-- Toolbar -->
		<div v-if="hasToolbar" class="table-toolbar">
			<!-- Left toolbar (bulk actions, filter, show/hide columns) -->
			<div class="table-toolbar__left flex flex-wrap gap-2 items-center">

				<!-- Bulk actions -->
				<div class="table-bulk-actions order-first" v-if="hasCheckedRows">
					<GDropdown align="left" width="64" class="table-actions-dropdown text-left" trigger-class="button">
						<template #trigger>
							<button type="button" class="dropdown-toggle">
								{{ __('table.actions') }}
							</button>
						</template>
						<template #content>
							<slot name="toolbarBulkActions"></slot>
						</template>
					</GDropdown>
				</div>

				<!-- Search form -->
				<GTableSearch class="order-last md:order-first" v-if="hasSearch" :search="searchValue" :placeholder="searchPlaceholder" @search="onSearch" />

				<GTableFilter v-if="filterForm"
					:fields="filterFields"
					:schema="filterForm"
					:columns="filterColumns"
					@submitFilter="onSubmitFilter"
					@clearFilter="onClearFilter">
				</GTableFilter>

				<!-- <GTableSorts :columns="columns" :sort="currentSort" @doSort="doSort" /> -->

				<GColumnsToggle v-if="showColumnsToggle" v-model="visibleColumns" :columns="columnOptions" />

				<slot name="toolbarLeft"></slot>
			</div>

			<!-- Right toolbar -->
			<div class="table-toolbar__right flex flex-wrap items-center space-x-2">
				<slot name="toolbarRight"></slot>
			</div>
		</div> <!-- /toolbar -->

		<!-- Danh sách filters & sorts hiện đang áp dụng -->
		<div v-if="showFiltering" v-cloak class="table-applied-filters">
			<GTableAppliedSearch :search="searchValue" @remove-search="onSearch('')" />
			<GTableAppliedFilters v-if="filter" :filter="filter" :filterForm="filterForm" @remove-filter="onRemoveFilter" />
			<GTableAppliedSorts :sort="currentSort" :columns="columns" @remove-sort="doSort('')" />
			<button type="button" class="font-semibold text-gray-500" @click.prevent="clearFiltersAndSort"><i class="bi bi-x"></i> {{ __('Xoá hết') }}</button>
		</div>

		<!-- Fake table, chỉ có thead, dùng làm sticky header -->
		<div v-if="stickyHeader" ref="stickyHeaderWrapper" class="table-wrapper sticky-header">
			<table class="table" :class="computedTableClass">
				<thead>
					<tr>
						<!-- Checkbox column (sticky) -->
						<th v-if="hasCheckbox" class="text-center checkbox-col sticky-col">
							<input type="checkbox" class="form-checkbox" v-model="isCheckAll" />
						</th>
						<!-- mobile expand/collapse khi table responsive (chỉ có ở mobile) -->
						<GTableTh v-if="tableResponsive && screenSize == 'mobile'" type="toggler" />
						<!-- data columns -->
						<template v-for="(col, index) in compColumns" :key="index">
							<GTableTh v-if="col.visible"
								:class="headerClass"
								:column="col"
								:sort-order="getSortOrder(col.name)"
								@do-sort="doSort"
							/>
						</template>
						<!-- actions column (ẩn khi table responsive và xem trên mobile hoặc không có hasActions) -->
						<GTableTh v-if="hasActions && (!tableResponsive || screenSize !== 'mobile')" type="actions" />
					</tr>
				</thead>
			</table>
		</div>

		<!-- Table -->
		<div class="table-wrapper" ref="tableWrapper" :class="tableWrapperClass">
			<table ref="table" class="table" :class="computedTableClass">
				<thead>
					<tr>
						<!-- Checkbox column (sticky) -->
						<th v-if="hasCheckbox" class="text-center checkbox-col sticky-col">
							<input type="checkbox" class="form-checkbox" v-model="isCheckAll" />
						</th>
						<!-- mobile expand/collapse khi table responsive (chỉ có ở mobile) -->
						<GTableTh v-if="tableResponsive && screenSize == 'mobile'" type="toggler" />
						<!-- data columns -->
						<template v-for="(col, index) in compColumns" :key="index">
							<GTableTh v-if="col.visible"
								:class="headerClass"
								:column="col"
								:sort-order="getSortOrder(col.name)"
								@do-sort="doSort"
							/>
						</template>
						<!-- actions column (ẩn khi table responsive và xem trên mobile hoặc không có hasActions) -->
						<GTableTh v-if="hasActions && (!tableResponsive || screenSize !== 'mobile')" type="actions" />
					</tr>
				</thead>
				<tbody v-if="dataRows != null">
					<tr v-if="dataRows.length === 0">
						<td :colspan="columns.length" class="text-center p-3">{{ __('table.empty_message') }}</td>
					</tr>
					<template v-else>
						<template v-for="(row, rowIndex) in dataRows" :key="rowIndex">
							<tr :class="rowClass">
								<!-- Checkbox column (sticky) -->
								<td v-if="hasCheckbox" class="text-center checkbox-col sticky-col">
									<input type="checkbox" class="form-checkbox" v-model="checkedValues" :value="row[checkboxField]" />
								</td>
								<!-- mobile expand/collapse details khi table responsive (chỉ có ở mobile) -->
								<GTableTd v-if="tableResponsive && screenSize == 'mobile'"
									type="toggler"
									@toggle-detail="openDetail"
								/>
								<!-- data columns -->
								<template v-for="(col, colIndex) in compColumns" :key="colIndex">
									<GTableTd v-if="col.visible"
										:column="col"
										:row="row"
										:highlight-negative-number="highlightNegativeNumber"
									>
										<slot :name="'cell-' + col.name" :row="row" :index="rowIndex"></slot>
									</GTableTd>
								</template>
								<!-- actions column (ẩn khi table responsive và xem trên mobile hoặc không có hasActions) -->
								<GTableTd v-if="hasActions && (!tableResponsive || screenSize !== 'mobile')" type="actions">
									<div class="flex items-center justify-end space-x-4 md:space-x-2">
										<slot name="cell-actions" :row="row" :rowIndex="rowIndex" :isDetail="false"></slot>
									</div>
								</GTableTd>
							</tr>
							<!-- Row dùng làm table details trên mobile -->
							<tr v-if="tableResponsive && screenSize == 'mobile'" class="detail open">
								<GTableTdDetails :colspan="columnsCountOnMobile" :columns="compColumns" :row="row">

									<template v-for="col in compColumns" #[cellSlotName(col)]>
										<slot :name="'cell-' + col.name" :row="row"></slot>
									</template>

									<template #cell-actions>
										<div v-if="hasActions" class="flex items-center space-x-4 justify-end">
											<slot name="cell-actions" :row="row" :rowIndex="rowIndex" :isDetail="true"></slot>
										</div>
									</template>
								</GTableTdDetails>
							</tr>

							<slot name="after-row" :row="row" :rowIndex="rowIndex"></slot>
						</template>
					</template>
					<GTableFooter :columns="compColumns" :data="footerData" :options="footer" :has-checkbox="hasCheckbox" :has-actions="hasActions">
						<template v-for="(col, colIndex) in compVisibleColumns" v-slot:[footerCellSlotName(col)]="{ row, index }">
							<slot :name="'footer-' + col.name" :row="row" :index="index"></slot>
						</template>
					</GTableFooter>
				</tbody>
			</table>
		</div> <!-- /wrapper -->

		<GTablePaginator v-if="hasPager"
			class="pt-6"
			v-bind="dataPagination"
			@changePage="onChangePage"
		/>
	</div>
</template>
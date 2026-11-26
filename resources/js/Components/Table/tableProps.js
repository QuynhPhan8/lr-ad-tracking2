export default {
    /**
	 * table options
	 */
	tableName: {
		type: String,
		default: '',
	},
	tableClass: { type: String, default: '' },
	tableWrapperClass: { type: String, default: '' },
	tableResponsive: { type: Boolean, default: false},

	viewSettings: { type: Object },

	/**
	 * header options
	 */
	stickyHeader: { type: Boolean, default: false },
	headerClass: { type: String, default: '' },

	/**
	 * rows options
	 */
	rows: { type: Array },
	rowClass: { type: String, default: '' }, /* Class cho tr */
	routes:{ type:String}, // routes để chỉnh css cho index riêng nếu cần

	/**
	 * fields options
	 */

	/* Bảng có cột checkbox ở đầu hay không */
	hasCheckbox: { type: Boolean, required: false, default: false },

	/* Checkbox value lấy từ field nào */
	checkboxField: { type: String, required: false, default: 'id' },

	/* Đổi màu cột dạng Number có giá trị âm */
	highlightNegativeNumber: { type: Boolean, default: true },

	/* Có cột actions (edit, delete,...) hay không */
	hasActions: { type: Boolean, default: true },

	/**
	 * column {
	 *  type: String (optional) - values: 'number', 'date', 'datetime', 'boolean',
	 * 	name: String,
	 *  label: String - header text,
	 *  sortable: Boolean - default: false,
	 *  sticky: Boolean - default: false,
	 *  display: Function (row) => {},
	 *  class: String,
	 *  align: String - values: 'left', 'center', 'right' - default: 'left',
	 *  mobile: Boolean
	 * }
	 */
	columns: { type: Array, required: true },

	/* Lựa chọn ẩn/hiện từng cột trong bảng hay không */
	showColumnsToggle: { type: Boolean, default: false },

	/**
	 * paging options
	 */
	pagination: {
		type: Object,
		default: {
			totalPages: 0,
			current: 1,
			pageSize: 0,
			totalRows: 0,
			pageName: 'page', /* query string phân trang */
		}
	},

	/**
	 * sort options
	 */
	/* Áp dụng cho sort nhiều tiêu chí (chưa dùng tới) */
	sorts: {
		type: Array,
		required: false,
		default() {
			return [];
		},
	},
	sort: {
		type: String,
		default: '',
	},
	sortName: {
		type: String,
		default: 'sort'
	},

	/**
	 * Filters
	 */
	filter: { type: Object, default: {}, },
	filterName: { type: String, default: 'filter', },
	hasSearch: { type: Boolean, default: false, },
	searchName: { type: String, default: 'search', },
	searchValue: { type: String, default: '', },
	searchPlaceholder: { type: String },

	/**
	 * Các fields trong form filter, hỗ trợ text, number, select, select2, date, datetime
	 * Ví dụ:
	 * [
	 *  {
	 *		"name": "search",
	 *		"label": "Tìm kiếm",
	 *		"type": "text"
	 *	},
	 *	{
	 *		"name": "is_active",
	 *		"label": "Hoạt động",
	 *		"type": "select",
	 *		"options": [
	 *		{
	 *			"label": "Đang hoạt động",
	 *			"value": "yes"
	 *		},
	 *		{
	 *			"label": "Ngưng hoạt động",
	 *			"value": "no"
	 *		}
	 *		],
	 *		"placeholder": "--- Hoạt động ---"
	 *	},
	 * ]
	 */
	filterForm: {
		type: Array,
		default: [],
	},

	/* Số cột form filter */
	filterColumns: {
		type: Number,
		default: 1, // 1, 2
	},

    /**
     * Inertia
     */
	/* url dùng load data bằng inertia */
    pageUrl: String,
	/* inertia partial reload https://inertiajs.com/partial-reloads */
    pageLoadOnly: {
		type: Array,
		default: ['rows', 'sort', 'filter', 'pagination', 'tableData']
	},
	pageLoadExcept: {
		type: Array,
		default: ['tableOptions']
	},

	/**
	 * Quick links
	 */

	quickLinks: {
		type: [Array, Object],
		default: [],
	},

	quickLinksClass: {
		type: String,
		default: '',
	},

	/**
	 * Ajax
	 */
	ajaxUrl: String,

	/**
	 * Views
	 */
	views: { type: Array },

	/**
	 * Footer
	 */
	footer: { type: Object },
	footerData: { type: Object },
};
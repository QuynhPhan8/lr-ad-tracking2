import { reactive } from "vue";

export default function useTableQuery(args) {

    let query = reactive({

        fields: args.fields,
        sort: args.sort,
        pageName: args.pageName,
        filterName: args.filterName,
        sortName: args.sortName,
        schema: args.schema,
        searchName: args.searchName,
        searchValue: args.searchValue,

        setSearch(search) {
            this.searchValue = search;
        },

        setFilter(filter) {
            this.fields = filter;
        },

        /**
         * Tạo params để query
         * @param {int} page
         * @returns params query string
         */
        data(page = 1) {
            const data = {};

            /** select2 dùng @vueform/multiselect
             * khi có autocomplete thì value là dạng object { label: '', value: ''}
             * nên lọc ra để chỉ lấy value làm query
             */
            for (const key in this.fields) {
                if (typeof this.fields[key] === 'object' && this.fields[key] != null && this.fields[key].hasOwnProperty('value')) {
                    this.fields[key] = this.fields[key].value;
                }
            }

            data[this.filterName] = { ...this.fields }
            data[this.sortName] = this.sort;
            data[this.pageName] = page;
            data[this.searchName] = this.searchValue;

            let queryData = this.removeEmptyOrNull(data);

            return queryData;
        },

        isFiltering() {
            const data = this.removeEmptyOrNull(this.fields);
            return data != null && Object.keys(data).length > 0;
        },

        clearFilter() {
            Object.keys(this.fields).forEach(x => this.fields[x] = null);
        },

        removeEmptyOrNull(obj) {
            const _this = this;
            if (obj == null) {
                return obj;
            }

            Object.keys(obj).forEach(key => {
                let value = obj[key];
                let hasProperties = value && Object.keys(value).length > 0;
                if (value === null || value === undefined || (typeof(value) === "string") && value.trim() === '') {
                    delete obj[key];
                }
                else if ((typeof value !== "string") && hasProperties) {
                    _this.removeEmptyOrNull(value);
                }
            });
            return obj;
        },
    });

    return query;
}
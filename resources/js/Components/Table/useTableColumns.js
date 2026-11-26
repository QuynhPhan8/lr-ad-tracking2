import { ref, computed, watch } from "vue";

export default function useTableColumns(props, screenSize) {

    const { columns, hasCheckbox, tableResponsive } = props;
    const visibleColumns = ref(columns.filter(x => !x.hidden ).map(x => x.name));

    const viewSettings = props.viewSettings;
    if (viewSettings?.hidden_columns) {
        visibleColumns.value = visibleColumns.value.filter(x => !viewSettings.hidden_columns.includes(x));
    }

    const compColumns = computed(() => {
        return columns.map((x, idx) => {
            if (screenSize.value == 'mobile' && idx > 0 && x.sticky) {
                x.sticky = false;
            }

            return {
                ...x,
                visible: isColumnVisible(x, idx)
            }
        });
    });

    const columnOptions = computed(() => {
        return columns.map(x => {
            return {
                value: x.name,
                label: x.label
            };
        })
    });

    const hasStickyColumns = computed(() => {
        return compColumns.value.findIndex((x) => x.sticky) >= 0;
    });

    const columnsCountOnMobile = computed(() => {
        let count = columns.reduce((counter, obj, index) => {
            if (obj.mobile || index == 0) counter += 1
            return counter;
        }, 0);

        if (hasCheckbox) {
            count ++;
        }

        count ++; // column expand toogle

        return count;
    });

    const isColumnVisible = (col, index) => {

        if(col.name == 'actions' && screenSize.value == 'desktop') {
            return true;
        }

        if (!visibleColumns.value.includes(col.name)) {
            return false;
        }

        if (!tableResponsive) {
            return true;
        } else {
            return screenSize.value == 'desktop' || col.mobile || index == 0;
        }
    };

    watch(visibleColumns, (newValue, oldValue) => {
        let hidden = columns.filter(x => !newValue.includes(x.name)).map(x => x.name);
        viewSettings.hidden_columns = hidden;

        axios.post(route('backend.user-view.save'), viewSettings)
            .catch((error) => console.log(error.mesage));
    });

    return {
        visibleColumns,
        columnOptions,
        hasStickyColumns,
        columnsCountOnMobile,
        compColumns,
    };
}
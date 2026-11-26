import { onMounted, watch, nextTick } from 'vue';

export default function useStickyHeader(props, visibleColumns, stickyHeaderWrapper, tableWrapper, table, screenSize)
{
    const syncStickyHeaderColumnWidth = () => {
        let stickyHeaderThs = stickyHeaderWrapper.value.querySelectorAll('thead th');
        let tableHeaderThs = table.value.querySelectorAll('thead th');

        /** Cập nhật width từng column từ table gốc sang fake table header */
        tableHeaderThs.forEach((elem, index) => {
            stickyHeaderThs[index].style.width = elem.getBoundingClientRect().width + 'px';
        });
    }

    /** watch visible columns để cập nhật lại width của fake table header
     * dùng trong trường hợp có dropbox ẩn hiện cột */
    watch(visibleColumns, async () => {
        if (props.stickyHeader) {
            await nextTick(); // chờ cập nhật DOM
            syncStickyHeaderColumnWidth();
        }
    });

    onMounted(() => {
        if (props.stickyHeader) {
            syncStickyHeaderColumnWidth(true);

            /** Tính top của sticky header, tính luôn height của #header vì #header cũng sticky */
            let marginTop = document.getElementById('header').offsetHeight;
            stickyHeaderWrapper.value.style.top = marginTop + 'px';

            /**
             * đẩy table gốc lên để ẩn <thead> dưới sticky header (-2px = border)
             * không thể đặt <thead> của table gốc 'display: none' để ẩn đi
             * vì khi display none thì width của các <th> khi đó là 0
             * mà ta cần width của <th> để gán width cho các <th> trong sticky header
             *
             * nếu table responsive và xem trên mobile thì không thực hiện việc này
             * */
            if (!(props.tableResponsive && screenSize.value == 'mobile')) {
                table.value.style.marginTop = (0 - table.value.querySelector('thead').clientHeight - 2) + 'px';
            }
        }
    });
};
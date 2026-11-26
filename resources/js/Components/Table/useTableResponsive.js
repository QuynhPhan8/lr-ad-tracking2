import { ref, onMounted, onUnmounted } from 'vue';

export default function useTableResponsive() {
    /* Xác định kích thước màn hình để ẩn/hiện cột trên mobile */
    const screenSize = ref('desktop');
    const mql = window.matchMedia('(min-width: 768px)');

    const changeBreakpoint = (e) => {
        if (e.matches) {
            screenSize.value = 'desktop';
        } else {
            screenSize.value = 'mobile';
        }
    };

    /* Mở/đóng phần nội dung chi tiết từng row  */
    const openDetail = (e) => {
        const target = e.target.closest('.detail-toggle');
        const trDetail = target.closest('tr').nextSibling;
        if (trDetail.classList.contains('open')) {
            trDetail.classList.remove('open');
            target.classList.remove('open');
        } else {
            trDetail.classList.add('open');
            target.classList.add('open');
        }
    }

    onMounted(() => {
        mql.addEventListener('change', changeBreakpoint);
        changeBreakpoint(mql);
    });

    onUnmounted(() => mql.removeEventListener('change', changeBreakpoint));

    return {
        screenSize,
        openDetail
    }
}
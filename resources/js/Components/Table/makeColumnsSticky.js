const calculateStickyColumnPosition = (tableElem, isOverflow) => {
    let rows = tableElem.querySelectorAll('tr');
    rows.forEach((row) => {
        let stickyTds = row.querySelectorAll('.sticky-col');
        let prevColWidth = 0;
        stickyTds.forEach((elem, idx) => {
            elem.style.left = `${prevColWidth}px`;
            prevColWidth += elem.getBoundingClientRect().width;
            if (idx === stickyTds.length - 1 && isOverflow) {
                elem.classList.add('last');
            }
        });
    });
}

export default function makeColumnsSticky(table, stickyHeaderWrapper, hasStickyHeader)
{
    const wrapper = table.value.parentElement;
    const isOverflow = wrapper.scrollWidth != Math.max(wrapper.offsetWidth, wrapper.clientWidth)
    calculateStickyColumnPosition(table.value, isOverflow);
    if (hasStickyHeader) {
        calculateStickyColumnPosition(stickyHeaderWrapper.value.querySelector('table'), isOverflow);
    }
}
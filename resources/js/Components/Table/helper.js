function makeTableStickyColumns(table) {
    table.style.position = 'relative';
    let rows = table.querySelectorAll('tr');
    rows.forEach((row) => {
        let stickyTds = row.querySelectorAll('.sticky-col');
        let prevColWidth = 0;
        stickyTds.forEach((elem, idx) => {
            elem.style.position = 'sticky';
            elem.style.left = `${prevColWidth}px`;
            prevColWidth += elem.getBoundingClientRect().width;
            if (idx === stickyTds.length - 1) {
                elem.classList.add('last');
            }
        });
    });
}

function makeTableStickyHeader(table) {
    let marginTop = document.getElementById('header').offsetHeight; // Add margin if the page has a top nav-bar

    let thead = table.querySelector('thead');
    thead.querySelectorAll('th').forEach((elem) => {
        elem.style.minWidth = elem.clientWidth + 'px';
    });
    table.querySelectorAll('tbody tr:first-child td').forEach((elem) => {
        elem.style.minWidth = elem.clientWidth + 'px';
    });

    let wrapper = table.closest('.table-wrapper');

    let fakeHeaderDiv = document.createElement('div');
    fakeHeaderDiv.setAttribute('class', wrapper.getAttribute('class'));
    fakeHeaderDiv.classList.remove('overflow-x-auto');
    fakeHeaderDiv.classList.add('sticky-header');
    fakeHeaderDiv.style.overflowX = 'hidden';
    fakeHeaderDiv.style.position = 'sticky';
    fakeHeaderDiv.style.top = marginTop + 'px';
    fakeHeaderDiv.style.zIndex = 9;

    let fakeHeaderTable = document.createElement('table');
    fakeHeaderTable.setAttribute('class', table.getAttribute('class'));
    //let fakeHeaderThead = thead.cloneNode(true);
    fakeHeaderTable.append(thead);
    fakeHeaderDiv.append(fakeHeaderTable);

    wrapper.insertAdjacentElement('beforebegin', fakeHeaderDiv);

    wrapper.addEventListener('scroll', () => {
        fakeHeaderDiv.scrollLeft = wrapper.scrollLeft;
    });
}

// function makeTableStickyHeader(table) {
//     let marginTop = document.getElementById('header').offsetHeight; // Add margin if the page has a top nav-bar

//     let thead = table.querySelector('thead');

//     window.addEventListener('scroll', () => {
//         const coordinates = table.getBoundingClientRect();
//         let tableTop = window.scrollY + coordinates.top;
//         const windowTop = window.pageYOffset || document.documentElement.scrollTop;

//         if (windowTop > tableTop) {
//             // lúc này màn hình vượt quá table nên coordinates.y < 0
//             // -2px khoảng hở dưới #header (tuỳ theme)
//             thead.style.transform = `translate(0, ${(-coordinates.y + marginTop - 2)}px)`;
//             //thead.style.top = `${(-coordinates.y + marginTop)}px`;
//         } else {
//             thead.style.transform = 'translate(0,0)';
//             //thead.style.top = `0px`;
//         }
//     }, { passive: true });
// }

function makeReponsiveTablesDragToScroll(table) {
    let elem = table.parentElement;

    if (!elem.classList.contains('table-responsive')) {
        return;
    }

    let isTableOverflow = elem.scrollHeight > elem.clientHeight
                            || elem.scrollWidth > elem.clientWidth;

    elem.style.cursor = isTableOverflow ? 'grab' : 'default';

    if (isTableOverflow) {
        elem.addEventListener('mousedown', onTableResponsiveMouseDown);
        elem.addEventListener('mouseleave', onTableResponsiveMouseLeave);
        elem.addEventListener('mouseup', onTableResponsiveMouseLeave);
        elem.addEventListener('mousemove', onTableResponsiveMouseMove);
    } else {
        elem.removeEventListener('mousedown', onTableResponsiveMouseDown);
        elem.removeEventListener('mouseleave', onTableResponsiveMouseLeave);
        elem.removeEventListener('mouseup', onTableResponsiveMouseLeave);
        elem.removeEventListener('mousemove', onTableResponsiveMouseMove);
    }
}

function onTableResponsiveMouseDown(e) {
    let elem = e.currentTarget;
    elem.dataset.isMouseDown = true;
    elem.classList.add('active');
    elem.dataset.startX = e.pageX - elem.offsetLeft;
    elem.dataset.scrollLeft = elem.scrollLeft;
}

function onTableResponsiveMouseLeave() {
    this.dataset.isMouseDown = false;
    this.classList.remove('active');
}

function onTableResponsiveMouseMove(e) {
    let elem = this;
    if (elem.dataset.isMouseDown === 'false') {
        // dataset property type is string
        return;
    }
    e.preventDefault();
    const x = e.pageX - elem.offsetLeft;
    const walk = (x - elem.dataset.startX) * 3; // scroll-fast
    elem.scrollLeft = elem.dataset.scrollLeft - walk;
}

export {
    makeTableStickyColumns,
    makeTableStickyHeader,
    makeReponsiveTablesDragToScroll,
};

import numeral from 'numeral';

numeral.register('locale', 'vi', {
    delimiters: {
        thousands: '.',
        decimal: ','
    },
    abbreviations: {
        thousand: 'k',
        million: ' triệu',
        billion: ' tỷ',
        trillion: ' nghìn tỷ'
    },
    ordinal: function () {
        return '.';
    },
    currency: {
        symbol: '₫'
    }
});

function formatNumber(number, locale = 'vi')
{
    let format = '0,0[.]00';

    if (locale != 'en') {
        numeral.locale('vi');
    } else {
        numeral.locale('en');
    }

    return numeral(number).format(format);
}

function formatCurrency(number, locale = 'vi')
{
    let format = '(0,0[.]00) $';

    if (locale != 'en') {
        numeral.locale('vi');
    } else {
        numeral.locale('en');
        format = '($0,0[.]00)';
    }

    return numeral(number).format(format);
}

function formatCompact(number, locale = 'vi')
{
    let format = '0,0[.]00a';

    if (locale != 'en') {
        numeral.locale('vi');
    } else {
        numeral.locale('en');
    }

    return numeral(number).format(format);
}

function arrayRange (start, stop, step = 1) {
    return Array.from(
        { length: (stop - start) / step + 1 },
        (value, index) => start + index * step
    );
}

export {
    numeral,
    formatNumber,
    formatCurrency,
    formatCompact,
    arrayRange
};
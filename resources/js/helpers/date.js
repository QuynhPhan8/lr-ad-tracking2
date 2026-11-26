import dayjs from "dayjs";

const formatter = (value, format = 'DD/MM/YYYY') => {
    if (value == null || value == '') {
        return '';
    }
    return dayjs(value).format(format);
}

function formatDate(date, format = 'DD/MM/YYYY') {
    return formatter(date, format);
}

function formatTime(time, format = 'HH:mm:ss') {
    return formatter(time, format);
}

function formatDateTime(datetime, format = 'DD/MM/YYYY HH:mm:ss') {
    return formatter(datetime, format);
}

export {
    dayjs,
    formatDate,
    formatTime,
    formatDateTime
}
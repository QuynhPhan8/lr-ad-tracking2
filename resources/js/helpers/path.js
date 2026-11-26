function public_path(path = '') {
    return '/' + path;
}

function asset_path(path = '') {
    return public_path('assets/' + path);
}

function storage_path(path = '') {
    return `/storage/${path}`;
}

export {
    public_path,
    asset_path,
    storage_path
}
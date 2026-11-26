// import Swal from 'sweetalert2/dist/sweetalert2.js';

// const SwalConfirm = (text, html = '', confirmText = __('general.confirm_ok'), denyText = __('general.confirm_cancel')) => Swal.fire({
//     icon: 'question',
//     title: text,
//     html: html,
//     showDenyButton: true,
//     confirmButtonText: confirmText,
//     denyButtonText: denyText,
//     showClass: {
//         icon: '' // disable icon animation
//     },
// });

// const SwalWarning = (text, html = '', confirmText = __('general.confirm_ok'), denyText = __('general.confirm_cancel')) => Swal.fire({
//     icon: 'warning',
//     title: text,
//     html: html,
//     showDenyButton: true,
//     confirmButtonText: confirmText,
//     denyButtonText: denyText,
//     showClass: {
//         icon: '' // disable icon animation
//     },
// });

// const ToastSuccess = (message) => butterup.toast({
//     message: message,
//     location: 'top-right',
//     dismissable: true,
//     icon: true,
//     type: 'success',
// });

// const ToastError = (message) => butterup.toast({
//     message: message,
//     location: 'top-right',
//     dismissable: true,
//     icon: true,
//     type: 'error',
// });

import { Notyf } from 'notyf';

const notyf = new Notyf({
    duration: 3000,
    dismissible: true,
    ripple: false,
    position: {
        x: 'right',
        y: 'top',
    },
});

const ToastSuccess = (message) => notyf.success(message);

const ToastError = (message) => notyf.error(message);

export {
    // Swal,
    // SwalConfirm,
    // SwalWarning,
    ToastSuccess,
    ToastError,
}
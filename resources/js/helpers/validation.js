import Pristine from 'pristinejs';

Pristine.addMessages('vi', {
    required: "Thông tin này không được để trống",
    email: "Địa chỉ email không hợp lệ",
    number: "Trường này phải là một số",
    integer: "Trường này phải là một số nguyên",
    url: "Địa chỉ URL không hợp lệ",
    tel: "Số điện thoại không hợp lệ",
    maxlength: "Trường này không được quá ${1} ký tự",
    minlength: "Trường này ít nhất phải ${1} ký tự",
    min: "Giá trị nhỏ nhất của trường này là ${1}",
    max: "Giá trị lớn nhất của trường này là ${1}",
    pattern: "Vui lòng nhập đúng định dạng",
    equals: "Giá trị xác nhận không đúng"
});

Pristine.setLocale(document.querySelector('meta[name="lang"]').content);

Pristine.addValidator("number-required", function(value) {
    // console.log('number-required', value);
    return value !== null && value !== undefined && value !== "";
}, "Vui lòng nhập dữ liệu", 10, false);

export default Pristine;
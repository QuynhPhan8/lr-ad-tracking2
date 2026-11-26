import Lang from 'lang.js';
import translations from '../messages.json';

let lang = new Lang();
/**
 * Vd: ngôn ngữ chính là 'vi'.
 * các file vue mẫu của jetstream dùng tiếng Anh, vd: 'Two Factor Authentication'
 * file vi.json:
 * - "Two Factor Authentication": "Xác thực hai yếu tố"
 * file en.json không có key này (vì vue dùng tiếng Anh nên không cần thiết)
 *
 * Nếu đặt fallback:
 * - locale 'vi' --> {{ __("Two Factor Authentication") }} = "Xác thực hai yếu tố"
 * - locale 'en' --> {{ __("Two Factor Authentication") }} = "Xác thực hai yếu tố"
 *      + vì fallback 'vi' nên sẽ lấy từ vi.json do en.json không có key này
 *      + để hiện tiếng Anh thì en.json phải có key:
 *          "Two Factor Authentication": "Two Factor Authentication" --> dư thừa
 *
 * Nếu không đặt fallback:
 * - locale 'vi' --> {{ __("Two Factor Authentication") }} = "Xác thực hai yếu tố"
 * - locale 'en' --> {{ __("Two Factor Authentication") }} = "Two Factor Authentication"
 *      + vì en.json không có key nên hiện text đó luôn
 *
 * Lưu ý: khi không đặt fallback thì các key ở các file lang *.php phải có đủ key ở các ngôn ngữ
 * nếu không thì sẽ hiện translation dạng 'message.key1' khi thiếu key.
 *
 */
//lang.setFallback('vi');
lang.setMessages(translations);

lang.setLocale(document.querySelector('meta[name="lang"]').content);

let trans_choice = function(key, count, replacements) {
    if (lang.has('strings.' + key)) {
        key = 'strings.' + key;
        return lang.choice(key, count, replacements);
    }

    return lang.choice(key, count, replacements);
}

let __ = function(key, replacements) {

    if (lang.has('strings.' + key)) {
        key = 'strings.' + key;
        return lang.get(key, replacements);
    }

    if (lang.has(key)) {
        return lang.get(key, replacements);
    }

    if (key.includes(':')) {
        key = lang._applyReplacements(key, replacements);
    }

    return key;
}

let __l = function(key, replacement) {
    return __(key, replacement).toLowerCase();
}

let __u = function(key, replacement) {
    return __(key, replacement).toUpperCase();
}

export {
    lang,
    __,
    __l,
    __u,
    trans_choice
}
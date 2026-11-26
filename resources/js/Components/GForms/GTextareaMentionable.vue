<script setup>
import { onMounted, ref, computed, inject, useAttrs, nextTick, watch } from 'vue';
import { nanoid } from 'nanoid';
import getCaretCoordinates from 'textarea-caret';

defineOptions({ inheritAttrs: false })

const props = defineProps({

    /** textbox value */
    modelValue: {
        type: String,
        default: '',
    },

    /**
     * @typedef {Object} Trigger
     * @property {string} key trigger key ('@', '#',...)
     * @property {Array.<Object>} options mảng các lựa chọn
     * @property {string} [optionValue=value] property dùng làm value cho option
     * @property {string} [optionLabel=label] property dùng làm label cho option
     * @property {number} [width=300] độ rộng list khi hiển thị
     * @property {boolean} [autocomplete=false] async options hay không
     */

    /** {Trigger[]} Mảng các loại trigger */
    triggers: {
        type: Array,
        required: true,
    },

    isLoading: {
        type: Boolean,
        required: false,
        default: false,
        note: 'In case some backend loading mechanism is working, show icon'
    },
});

const emit = defineEmits(['update:modelValue', 'onMention', 'submitForm']);

defineExpose({ focus: () => input.value.focus() });

const attrs = useAttrs();

const fieldRequired = inject('required', false);

const required = computed(() => {
    return fieldRequired || attrs.required;
});

const elementIds = computed(() => {
    let id = attrs.id ?? `input-${nanoid(8)}`;
    return {
        input: id,
        ul: id + '-list',
    };
});

/* Template Refs */
const textarea = ref(null);
const list = ref(null);

/** {string} textarea value */
const inputValue = ref(props.modelValue); // textarea value

/** @type {Trigger} trigger đang mở */
const activeTrigger = ref(null);

/** mở hay đóng list lựa chọn */
const open = ref(false);

 /** Danh sách lựa chọn sau khi trigger bằng ký tự (@ # ...) */
const suggestions = ref([]);

/** li đang được chọn trong suggestion list */
const currentLi = ref(0);

watch(() => props.modelValue, async (newVal, oldVal) => {
    if (newVal != oldVal) {
        inputValue.value = newVal;
    }
})

function getTriggerByKey(key)
{
    let defaults = {
        optionValue: 'value',
        optionLabel: 'label',
        width: 300,
        autocomplete: false,
    };

    return Object.assign(defaults, props.triggers.find(x => x.key === key));
}

function triggerControl()
{
    const caretLocation = textarea.value.selectionStart;
    const mention = findClosestMention(caretLocation);

    if (!mention.isCaretInMention) {
        closeSuggestions();
        return;
    }

    activeTrigger.value = getTriggerByKey(mention.key);
    filterSuggestionsList(mention.text);
    openSuggestions(mention);
}

/**
 * @typedef {Object} Mention
 * @property {string} key trigger key ('@', '#',...)
 * @property {number} location vị trí mention tính cả key
 * @property {boolean} isCaretInMention dấu nháy có đang đặt ở trong mention hay không
 * @property {string} text mention text, null nếu dấu nháy ở ngoài mention
 */

/**
 * Tìm mention gần nhất so với dấu nháy
 *
 * @param {number} caretLocation vị trí dấu nháy
 * @param {boolean} [wordBoundary=false] lấy trọn từ hay không
 * @return {Mention}
 */
function findClosestMention(caretLocation, wordBoundary = false)
{
    const mentionsSortedByLastIndex = props.triggers
        .map(trigger => {
            return {
                key: trigger.key,
                location: inputValue.value.lastIndexOf(trigger.key, caretLocation)
            }
        })
        .sort((a, b) => b.location - a.location /* desc */);

    /** @type {Mention} */
    const mention = mentionsSortedByLastIndex[0];
    mention.isCaretInMention = isCaretInMention(mention.location, caretLocation);
    mention.text = mention.isCaretInMention ? getMentionText(mention.location, caretLocation, wordBoundary) : null;

    return mention;
}

function isCaretInMention(mentionLocation, caretLocation)
{
    /** Trường hợp chưa có mention nào */
    if (mentionLocation === -1) {
        return false;
    }

    /**
     * Lấy chuỗi từ vị trí ký hiệu đến dấu nháy.
     * mentionLocation + 1 vì không lấy ký hiệu
     * ví dụ: lorem #ips|um --> ips
    */
    const selection = inputValue.value.substring(mentionLocation + 1, caretLocation);

    /**
     * Nếu chuỗi lấy được có khoảng trắng có nghĩa là dấu nháy không đặt trong cụm từ mention
     * ví dụ: Lorem #ipsum do|lor sit --> "ipsum do" --> false
     */
    if (selection.includes(' ')) {
        return false;
    }

    return true;
}

function getMentionText(mentionLocation, caretLocation, getWord = false)
{
    /**
     * mentionLocation + 1 vì không lấy ký hiệu
     * ví dụ: lorem #ips|um --> ips
     */
    let start = mentionLocation + 1;
    let end = caretLocation;

    if (getWord) {
        let nextSpaceLocation = inputValue.value.indexOf(' ', caretLocation);
        end = nextSpaceLocation > -1 ? nextSpaceLocation : inputValue.value.length;
    }

    return inputValue.value.substring(start, end);
}

function filterSuggestionsList(searchString)
{
    if (searchString) {
        emit('onMention', {search: searchString, mode: activeTrigger.value.key});
    } else {
        emit('onMention', {search: null, mode: activeTrigger.value.key});
    }

    if (activeTrigger.value.autocomplete) {
        // TODO ajax search
    } else {
        let trigger = activeTrigger.value;
        suggestions.value = trigger.options.filter((x) => {
            return strIncludes(x[trigger.optionValue].toString(), searchString) ||
                strIncludes(x[trigger.optionLabel].toString(), searchString);
        });
    }
}

function openSuggestions(mention)
{
    setListPosition(mention.location);
    currentLi.value = suggestions.value.length ?
        Math.max(suggestions.value.findIndex(x => x.value === mention.text), 0) :
        -1;
    open.value = true;
}

function closeSuggestions()
{
    if (open.value) {
        open.value = false;
        currentLi.value = -1;
    }
}

function setListPosition(mentionLocation) {

    /* Lấy thông tin kích thước textarea */
    let textAreaBounds = textarea.value.getBoundingClientRect();
    let textAreaWidth = textAreaBounds.width;

    /* Lấy thông tin kích thước list */
    let listWidth = activeTrigger.value.width ?? 300;
    list.value.style.width = listWidth + 'px';

    /**
     * Tính toạ độ để đặt list
     * @see https://github.com/component/textarea-caret-position?tab=readme-ov-file#api
    */
    let coords = getCaretCoordinates(textarea.value, mentionLocation);

    let listRight = coords.left + listWidth + 8;
    if (listRight <= textAreaWidth) {
        /** Trường hợp list còn nằm trong phạm vi textarea */
        list.value.style.top = coords.top + coords.height + 'px';
        list.value.style.left = coords.left + 8 + 'px';
    } else {
        /** trường hợp list vượt quá bên phải textarea -> đặt list ngay sát biên phải textarea */
        let listLeft = textAreaWidth - listWidth;
        list.value.style.top = coords.top + coords.height + 'px';
        list.value.style.left = listLeft + 'px';
    }
}

async function selectSuggestion(listItemIndex)
{
    if (!open.value) return;

    if (listItemIndex >= 0) {
        const caretLocation = textarea.value.selectionStart;
        const mention = findClosestMention(caretLocation, true);
        const search = mention.text;
        /** replacement .toString() vì có trường hợp value là số */
        const replacement = suggestions.value[listItemIndex][activeTrigger.value.optionValue].toString();
        const startIndex = mention.location + 1;

        updateInputValueAndEmitEvent(
            replaceAt(
                inputValue.value,
                search,
                replacement,
                startIndex
            ));

        await setCaretPosition(startIndex + replacement.length);
    }

    closeSuggestions();
    textarea.value.focus();
}

function updateInputValueAndEmitEvent(value) {
    inputValue.value = value;
    emit('update:modelValue', value);
}

async function setCaretPosition(position)
{
    await nextTick();
    scrollListItemIntoView();
    textarea.value.selectionEnd = position;
}

function scrollListItemIntoView() {
    let parentUL = document.getElementById(elementIds.value.ul);
    let selected = parentUL.getElementsByClassName("active");
    if (selected[0] != null) {
        let oH = parentUL.offsetHeight;
        let oT = selected[0].offsetTop;
        let d = oT - oH;
        parentUL.scrollTo(0, d + selected[0].clientHeight);
    }
}

function replaceAt(input, search, replacement, startIndex)
{
    return input.slice(0, startIndex) + replacement + input.slice(startIndex + search.length, input.length);
}

function strIncludes(str, search) {
    return str.toLowerCase().includes(search.toLowerCase());
}

//#region /*---------- Events ---------- */
function onFocusIn()
{
    triggerControl();
}

function onFocusOut(event)
{
    /**
     * nếu chuyển focus từ input sang list hoặc từ list sang input thì không làm gì cả.
     * ngược lại thì ẩn list
     */
    if (event.relatedTarget && event.relatedTarget.id && (elementIds.value.input === event.relatedTarget.id || elementIds.value.ul === event.relatedTarget.id)) {
        event.preventDefault();
        return;
    }

    closeSuggestions();
}

async function onInput(event)
{
    updateInputValueAndEmitEvent(event.target.value);

    /**
     * event.data = ký tự vừa được nhập hoặc chuỗi vừa được paste
     * nút Delete & Backspace = null
     */
    if (event.data === ' ') {
        await selectSuggestion(currentLi.value);
    } else {
        triggerControl();
    }
}

async function onEnterKeyPressed(event)
{
    if (!open.value) return;

    await selectSuggestion(currentLi.value);
    event.preventDefault();
}

function onEscapeKeyPressed()
{
    if (!open.value) return;

    closeSuggestions();
}

function onArrowKeyPressed()
{
    triggerControl();
}

async function onUpKeyPressed(event)
{
    if (!open.value) return;

    if (currentLi.value === 0) return;

    currentLi.value--;
    await nextTick();
    scrollListItemIntoView();
    event.preventDefault();
}

async function onDownKeyPressed(event)
{
    if (!open.value) return;

    if (currentLi.value == suggestions.value.length - 1) return;

    currentLi.value++;
    await nextTick();
    scrollListItemIntoView();
    event.preventDefault();
}

async function onLiClick(index)
{
    await selectSuggestion(index);
}

function submitForm(e)
{
    /** @see https://developer.mozilla.org/en-US/docs/Web/API/HTMLFormElement/requestSubmit#usage_notes */
    e.target.closest('form').requestSubmit();
    emit('submitForm');
}

onMounted(() => {
    if (textarea.value.hasAttribute('autofocus')) {
        textarea.value.focus();
    }
});

//#endregion

</script>

<template>
    <div class="relative">
        <textarea ref="textarea"
            :id="elementIds.input"
            :required="required"
            class="form-textarea"
            :value="inputValue"
            v-bind="{ ...$attrs }"
            @click="onFocusIn"
            @blur="onFocusOut"
            @input="onInput($event)"
            @keydown.enter="onEnterKeyPressed"
            @keydown.tab="onEnterKeyPressed"
            @keydown.esc="onEscapeKeyPressed"
            @keydown.up="onUpKeyPressed"
            @keydown.down="onDownKeyPressed"
            @keyup.left="onArrowKeyPressed"
            @keyup.right="onArrowKeyPressed"
            @keydown.shift.enter.exact.prevent="submitForm"
            autocomplete="off"
        ></textarea>

        <ul :id="elementIds.ul"
            @blur="onFocusOut"
            class="auto-complete dropdown-menu"
            ref="list"
            tabindex="-1"
            v-show="open">
            <span role="status" v-if="isLoading">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
            <li v-for="(suggestion, index) in suggestions" :key="index"
                :class="{'active' : index == currentLi}"
                @click="onLiClick(index)"
                class="cursor-pointer hover:bg-slate-100 px-2 py-1"
            >
                {{ suggestion[activeTrigger.optionValue] }} - {{ suggestion[activeTrigger.optionLabel] }}
            </li>

            <li class="px-2 py-1 text-gray-400" v-if="suggestions.length === 0">
                <span v-if="isLoading">{{ __('Đang tìm...') }}</span>
                <span v-else>{{ __('Không có lựa chọn...') }}</span>
            </li>
        </ul>
    </div>

</template>

<style scoped>
    ul.auto-complete.dropdown-menu {
        display: block;
        position: absolute;
        top: 24px;
        left: -9999px;
        max-height: 150px;
        max-width: 300px;
        width: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
        background-color: #fff;
        z-index: 999;
    }

    .active {
        background-color: #f1f5f9;
    }
</style>
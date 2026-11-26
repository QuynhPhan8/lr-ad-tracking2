<script setup>
import { onMounted, ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Editor from '@tinymce/tinymce-vue';

const filePickerPrefix = usePage().props.backend_prefix;

const props = defineProps({
    modelValue: {
        type: [String, Number],
    },
    height: {
        type: [Number, String],
        default: 400,
    },
    profile: {
        type: String,
        default: 'full',
    },
});

const profileOptions = {
    full: {
        plugins: 'advlist anchor autoresize code codesample emoticons fullscreen image insertdatetime link lists media quickbars table wordcount',
        toolbar: 'blocks bold italic forecolor backcolor removeformat | align numlist bullist | table image link unlink anchor media | emoticons insertdatetime | fullscreen code undo redo',
        menubar: true,
    },
    simple: {
        plugins: 'advlist anchor autoresize code codesample emoticons fullscreen image insertdatetime link lists media quickbars table wordcount',
        toolbar: 'bold forecolor removeformat align numlist bullist link emoticons code',
        menubar: false,
    }
};

const selectedProfile = profileOptions.hasOwnProperty(props.profile) ? props.profile : 'full';

const minHeight = computed(() => {
    let height = props.height;
    if(typeof props.height ==='string' && props.height.endsWith('px')) {
        height = props.height.replace('px', '');
    };
    return parseInt(height);
});

const tinyMCEOptions = {
    ...profileOptions[selectedProfile],
    statusbar: true,
    promotion: false,
    branding: false,
    resize: true,
    deprecation_warnings: false,
    min_height: minHeight.value,
    //height: props.height, //không chạy khi có plugin autoresize

    font_size_input_default_unit: 'px',
    entity_encoding: 'raw',
    relative_urls: false,
    remove_script_host: true,
    convert_urls: true,

    automatic_uploads: true,
    images_reuse_filename: true,
    image_advtab: true,
    image_dimensions: false,

    insertdatetime_formats: [ '%d-%m-%Y', '%d/%m/%Y', '%D', '%Y-%m-%d', '%H:%M:%S', '%I:%M:%S %p', ],

    toolbar_mode: 'wrap',

    quickbars_insert_toolbar: false,
    quickbars_selection_toolbar: 'bold italic forecolor | blocks | quicklink blockquote',

    content_style: 'body { font-size: 14px; color: #374151 }',

    file_picker_callback (callback, value, meta) {
        let x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth
        let y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight

        tinymce.activeEditor.windowManager.openUrl({
            url : `/${filePickerPrefix}/elfinder/tinymce5`,
            title : 'File manager',
            width : x * 0.8,
            height : y * 0.8,
            onMessage: function (dialogApi, details) {
                if (details.mceAction === 'fileSelected') {
                    const file = details.data.file;

                    // Make file info
                    const info = file.name;

                    // Provide file and text for the link dialog
                    if (meta.filetype === 'file') {
                        callback(file.url, {text: info, title: info});
                    }

                    // Provide image and alt text for the image dialog
                    if (meta.filetype === 'image') {
                        callback(file.url, {alt: info});
                    }

                    // Provide alternative source and posted for the media dialog
                    if (meta.filetype === 'media') {
                        callback(file.url);
                    }

                    dialogApi.close();
                }
            }
        })
    }
};

const emit = defineEmits(['update:modelValue']);

const computedValue = computed({
    get() {
        return props.modelValue;
    },

    set(val) {
        emit("update:modelValue", val);
    },
});

</script>

<template>
    <Editor :init="tinyMCEOptions" v-model="computedValue"></Editor>
</template>
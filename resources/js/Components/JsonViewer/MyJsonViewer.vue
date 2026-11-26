<template>
    <MyJsonViewerItem
        class="root-item"
        :data="parsed"
        :maxDepth="maxDepth"
    />
</template>

<script setup>
import { computed, ref } from 'vue';
import MyJsonViewerItem from './MyJsonViewerItem.vue';

const props = defineProps({
    data: {
        required: true,
    },
    rootKey: {
        type: String,
        default: 'root',
    },
    maxDepth: {
        type: Number,
        required: false,
        default: 1,
    },
    wrapSimpleArray: {
        type: Boolean,
        default: true,
    },
    wrapSimpleArrayLength: {
        type: Number,
        default: 2,
    }
});

const build = (
    key,
    val,
    depth,
    path,
    includeKey,
    parentType,
) => {
    if (isObject(val)) {
        // Build Object
        let children = [];
        for (let [childKey, childValue] of Object.entries(val)) {
            children.push(
                build(
                    childKey,
                    childValue,
                    depth + 1,
                    includeKey ? `${path}${key}.` : `${path}`,
                    true,
                    parentType
                )
            );
        }
        return {
            key: key,
            type: 'object',
            parentType: parentType,
            depth: depth,
            path: path,
            length: children.length,
            children: children,
        };
    } else if (isArray(val)) {
        // console.log(val);
        // if (props.wrapSimpleArray && (val.length >= props.wrapSimpleArrayLength && !isObject(val[0]) && !isArray(val[0]))) {
        //     return {
        //         key: key,
        //         type: 'value',
        //         parentType: parentType,
        //         path: includeKey ? path + key : path.slice(0, -1),
        //         depth: depth,
        //         value: JSON.stringify(val),
        //     };
        // }
        // Build Array
        let children = [];
        for (let i = 0; i < val.length; i++) {
            children.push(
                build(
                    i.toString(),
                    val[i],
                    depth + 1,
                    includeKey ? `${path}${key}[${i}].` : `${path}`,
                    false,
                    'array'
                )
            );
        }
        return {
            key: key,
            type: 'array',
            parentType: 'array',
            depth: depth,
            path: path,
            length: children.length,
            children: children,
        };
    } else {
        // Build Value
        return {
            key: key,
            type: 'value',
            parentType: parentType,
            path: includeKey ? path + key : path.slice(0, -1),
            depth: depth,
            value: val,
        };
    }
};

const isObject = val => {
    return typeof val === 'object' && val !== null && !isArray(val);
};

const isArray = val => {
    return Array.isArray(val);
};

//computed functions

const parsed = computed(() => {
    if (typeof props.data === 'object') {
        return build(props.rootKey, { ...props.data }, 0, '', true, 'object');
    }

    return {
        key: props.rootKey,
        type: 'value',
        path: '',
        depth: 0,
        value: props.data,
        parentType: 'object',
    };
});

</script>
<style>
.root-item {
    --vjc-key-color: #0977e6;
    --vjc-string-color: #268bd2;
    --vjc-number-color: #2aa198;
    --vjc-boolean-color-false: #cb4b16;
    --vjc-boolean-color-true: green;
    --vjc-null-color: #6c71c4;
}

.json-view-item:not(.root-item) {
    margin-left: 10px;
}

.json-view-item:last-child {
    border-bottom: none;
}

</style>
<script setup>
import { ref, computed } from 'vue';
import HeaderMenuItem from './HeaderMenuItem.vue';

const props = defineProps({
    item: {
        type: Object,
        required: true
    },
    level: {
        type: Number,
        default: 0
    }
});

const linkClasses = computed(() => {
    let classes = "nav-link flex items-center text-gray-700 px-4 py-2";

    if (props.item.isActive) {
        classes += " active";
    }

    if (props.level > 0) {
        classes += " hover:bg-gray-100";
    }

    if (props.item.class) {
        classes += ' ' + item.class;
    }

    return classes;
});

const subMenuClasses = computed(() => {
    let classes = "sub-menu absolute z-[10] hidden min-w-60 rounded bg-white p-0 py-2 shadow";

    if (props.level == 0) {
        classes += " top-full lefft-0";
    } else {
        classes += " top-0 left-[95%]";
    }

    return classes;
});

</script>

<template>
     <li class="nav-item relative">
        <!-- menu item dạng link bình thường -->
        <a v-if="!item.inertia || item.nolink"
            :href="item.nolink ? 'javascript:;' : item.url"
            :class="linkClasses"
        >
            <i v-if="level == 0" :class="item.icon ? item.icon : 'bi bi-grid'"></i><span class="flex-1 ml-1">{{ item.title }}</span>

            <div v-if="item.children?.length" class="ml-1">
                <i style="font-size: 12px" class="bi" :class="level == 0 ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
            </div>
        </a>

        <!-- menu item dạng link inertia -->
        <Link v-else
            :href="item.url"
            :class="linkClasses"
        >
            <i v-if="level == 0" :class="item.icon ? item.icon : 'bi bi-grid'"></i><span class="flex-1 ml-1">{{ item.title }}</span>

            <div v-if="item.children?.length" class="ml-1">
                <i style="font-size: 12px" class="bi" :class="level == 0 ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
            </div>
        </Link>

        <!-- submenu -->
        <ul v-if="item.children?.length" :class="subMenuClasses">
            <HeaderMenuItem v-for="(cItem, cIndex) in item.children"
                :key="'c' + cIndex"
                :item="cItem"
                :level="level + 1"
            ></HeaderMenuItem>
        </ul>
    </li>
</template>
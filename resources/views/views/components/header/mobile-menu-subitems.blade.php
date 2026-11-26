@props(['items' => [], 'level' => 1])

<ul class="block z-50 py-0.5 ml-3"
    style="min-width: 12rem" x-description="Dropdown menu" x-show="open" role="menu"
    aria-orientation="vertical">
    @foreach ($items as $item)
    <li class="relative menu__item" @if ($item->hasChildren()) x-data="{ open: false }" @keydown.escape.stop="open = false" @click.away="open = false" @endif>
        <a class="menu__link block w-full py-2 pl-4 pr-10 relative whitespace-nowrap" href="{!! $item->url() !!}"
            @if ($item->hasChildren()) aria-haspopup="true" x-bind:aria-expanded="open" @endif
        >
            {!! $item->title !!}

            @if ($item->hasChildren())
            <!-- caret -->
            <span class="inline-block mt-1 pt-1 absolute right-3" @click.prevent="open = !open">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="transform transition duration-300"
                    :class="{ 'rotate-90' : open , 'rotate-0' : !open }" width=".8rem"
                    height=".8rem" fill="currentColor" viewBox="0 0 512 512">
                    <polyline points="184 112 328 256 184 400"
                        style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px" />
                </svg>
            </span>
            @endif
        </a>

        @if ($item->hasChildren())
        <x-header.mobile-menu-subitems :items="$item->children" :level="$level + 1" />
        @endif
    </li>
    @endforeach
</ul>
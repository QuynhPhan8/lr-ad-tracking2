@props(['items' => [], 'level' => 1])

@php
    $class =  match($level) {
        2 => 'left-full top-0',
        default => 'left-1/2 -translate-x-1/2'
    };

@endphp

<!-- dropdown menu -->
<ul class="menu__subitems block absolute right-auto transform border-t-2 z-50 py-0.5 shadow-md {{ $class }}"
    style="min-width: 12rem; display: none;" x-show="open" role="menu"
    aria-orientation="vertical" x-transition:enter="transition duration-200"
    x-transition:enter-start="transform opacity-0 translate-y-4"
    x-transition:enter-end="transform opacity-100 translate-y-0" x-transition:leave="transition translate-y-4"
    x-transition:leave-start="transform opacity-100 translate-y-0"
    x-transition:leave-end="transform opacity-0 translate-y-4">

    @foreach($items as $item)
    <li class="menu__item relative {{ $item->class ?? '' }}" @if ($item->hasChildren()) x-data="{ open: false }" @keydown.escape.stop="open = false" @mouseleave="open = false" @endif>
        <a class="menu__link block w-full py-2 px-6 clear-both whitespace-nowrap" href="{!! $item->url !!}" @if ($item->hasChildren()) @mouseenter="open = !open" aria-haspopup="true" x-bind:aria-expanded="open" aria-expanded="false" @endif @if ($item->target) target="{{ $item->target }}" @endif
        >
            {!! $item->title !!}
            @if ($item->hasChildren())
            <!-- caret -->
            <span class="inline-block float-right mt-1 pt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="transform -rotate-90" width=".8rem" height=".8rem" fill="currentColor" viewBox="0 0 512 512"> <polyline points="112 184 256 328 400 184" style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"> </polyline> </svg>
            </span>
            @endif
        </a>
        @if ($item->hasChildren())
        <!--dropdown submenu-->
        <x-header.menu-subitems :items="$item->children" :level="$level + 1" />
        @endif
    </li>
    @endforeach
</ul>
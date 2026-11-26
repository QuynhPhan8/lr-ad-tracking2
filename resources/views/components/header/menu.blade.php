@props(['items' => []])
<ul {{ $attributes->merge(['class' => 'menu flex grow']) }}>
    @foreach($items as $item)
    <li class="relative menu__item {{ $item->class ?? '' }}" @if ($item->hasChildren()) x-data="{ open: false }" @keydown.escape.stop="open = false" @mouseleave="open = false" @endif>
        <a class="menu__link group block lg:py-5 lg:px-4 whitespace-nowrap" href="{!! $item->url !!}"
            @if ($item->target) target="{{ $item->target }}" @endif
            @if ($item->hasChildren()) @mouseenter="open = !open" aria-haspopup="true" x-bind:aria-expanded="open" aria-expanded="false" @endif
        >
            <span class="menu__indicator absolute bottom-4 left-1/2 transform -translate-x-1/2 w-8 h-0.5 transition duration-700 ease-in-out opacity-0 group-hover:opacity-100"></span>
            {!! $item->title !!}

            @if ($item->hasChildren())
            <!-- caret -->
            <span class="inline-block ml-2">
                <svg xmlns="http://www.w3.org/2000/svg" width=".8rem" height=".8rem" fill="currentColor" viewBox="0 0 512 512"> <polyline points="112 184 256 328 400 184" style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"> </polyline> </svg>
            </span>
            @endif
        </a>

        @if ($item->hasChildren())
        <x-header.menu-subitems :items="$item->children" />
        @endif
    </li>
    @endforeach

</ul>
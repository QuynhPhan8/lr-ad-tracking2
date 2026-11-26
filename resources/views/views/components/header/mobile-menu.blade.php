@props(['items' => []])

<div {{ $attributes->merge(['class' => 'mobile-menu-wrapper lg:hidden fixed w-full h-full inset-0 z-50']) }} x-description="Mobile menu" x-show="open" style="display: none;">
    <!-- bg open -->
    <span class="fixed bg-gray-900 bg-opacity-70 w-full h-full inset-x-0 top-0"></span>

    <!-- Mobile navbar -->
    <nav class="mobile-menu flex flex-col left-0 w-64 fixed top-0 py-4 h-full overflow-auto"
        x-show="open" @click.away="open=false" x-description="Mobile menu" x-show="open" role="menu"
        aria-orientation="vertical" aria-labelledby="navbartoggle"
        x-transition:enter="transform transition-transform duration-300" x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="-translate-x-0" x-transition:leave="transform transition-transform duration-300"
        x-transition:leave-start="-translate-x-0" x-transition:leave-end="-translate-x-full">
        <div class="mb-auto">
            <!--logo-->
            <div class="text-center px-4 mb-8">
                <x-app-logo where="offcanvas" />
            </div>
            <!--navigation-->
            <div class="mb-4">
                <nav class="relative flex flex-wrap items-center justify-between">
                    <ul class="menu w-full flex flex-col">
                        @foreach ($items as $item)

                        <li class="relative menu__item" @if ($item->hasChildren()) x-data="{ open: false }" @keydown.escape.stop="open = false" @click.away="open = false" @endif>
                            <a href="{!! $item->url !!}" class="menu__link block py-3 pl-4 pr-10 relative"
                                @if ($item->hasChildren()) aria-haspopup="true" x-bind:aria-expanded="open" @endif>
                                {!! $item->title !!}

                                @if ($item->hasChildren())
                                <!-- caret -->
                                <span class="inline-block absolute right-3 mt-1 pt-1" @click.prevent="open = !open">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="transform transition duration-300"
                                        :class="{ 'rotate-90' : open , 'rotate-0' : !open }" width=".8rem"
                                        height=".8rem" fill="currentColor" viewBox="0 0 512 512">
                                        <polyline points="184 112 328 256 184 400"
                                            style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px" />
                                    </svg>
                                </span>
                                @endif
                            </a>

                            @if ($item->hasChildren())
                            <x-header.mobile-menu-subitems :items="$item->children" />
                            @endif
                        </li>

                        @endforeach
                    </ul>
                </nav>
            </div>
        </div>
    </nav>
</div><!-- End Mobile menu -->
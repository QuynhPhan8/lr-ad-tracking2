@props([
'logo_url',
'direction' => 'left',
])

@php
    $mainMenu = App\Modules\Menu\Models\AppMenuCollection::get('frontend')->items();
@endphp

<!-- mobile navigation -->
<div class="mobile-nav flex flex-row justify-between py-3 lg:hidden">
    <!-- logo -->
    <x-app-logo where="mobile" />

    <!-- navbar toggler -->
    <div class="right-0 flex items-center">

        <x-header.user-menu />

        <!-- Mobile menu button-->
        @auth
        <button id="navbartoggle" type="button"
            class="inline-flex items-center justify-center text-gray-800 hover:text-gray-700 focus:outline-none focus:ring-0"
            aria-controls="mobile-menu" @click="open = !open" aria-expanded="false"
            x-bind:aria-expanded="open.toString()">
            <span class="sr-only">Mobile menu</span>
            <svg x-description="Icon closed" x-state:on="Menu open" x-state:off="Menu closed" class="block h-8 w-8"
                :class="{ 'hidden': open, 'block': !(open) }" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>

            <svg x-description="Icon open" x-state:on="Menu open" x-state:off="Menu closed" class="hidden h-8 w-8"
                :class="{ 'block': open, 'hidden': !(open) }" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        @endauth
    </div>
</div>

<!-- Mobile menu -->
@auth
<x-header.mobile-menu :items="$mainMenu"/>
@endauth
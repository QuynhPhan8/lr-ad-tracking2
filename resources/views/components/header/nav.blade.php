@props(['logo_url'])
@php
    $mainMenu = App\Modules\Menu\Models\AppMenuCollection::get('frontend')->items();
    // $mainMenu = MenuManager::get('primary');
@endphp

<!-- desktop nav -->
<div class="desktop-nav hidden lg:flex flex-row flex-nowrap items-center justify-between py-2" id="desktop-nav">
    <!-- logo -->
    <x-app-logo />

    <!-- menu -->
    <x-header.menu :items="$mainMenu" id="main-menu" class="mr-auto" />

    <x-header.user-menu />
</div><!-- end desktop menu -->
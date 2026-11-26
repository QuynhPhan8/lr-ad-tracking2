<header id="main-header" class="main-header">
    <!-- Navbar -->
    <nav x-data="{ open: false }"
        class="flex flex-nowrap lg:flex-start items-center z-20 top-0 left-0 right-0 bg-white">
        <div class="container mx-auto">
            <x-header.mobile-nav logo_url="{{ asset('/assets/img/front-logo.png') }}" />
            <x-header.nav logo_url="{{ asset('/assets/img/front-logo.png') }}" />
        </div>
    </nav><!-- End Navbar -->
</header>
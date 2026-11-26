<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta inertia head-key="lang" name="lang" content="{{ app()->getLocale() }}">

        <title inertia>{{ settings()->get('site_name', config('app.name', 'Laravel')) }}</title>

        <!-- Favicons -->
        <link rel="icon" type="image/png" sizes="16x16" href="{{ settings()->get('site_icon', config('site.favicon')) }}">

        <!-- Fonts -->
        {{-- <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=roboto:400,500,600,700&display=swap" rel="stylesheet" /> --}}

        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
        <link href="{{ asset('assets/vendor/vue-select/vue-select.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/notyf/notyf.css') }}" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite([
            'resources/css/app.css',
            'resources/js/app.js',
            'resources/js/lang.js',
            "resources/js/Pages/{$page['component']}.vue"]
        )
        @inertiaHead
    </head>
    <body class="antialiased">
        <div class="main-wrapper">
            @inertia
        </div>

        <a href="#" class="back-to-top fixed flex right-4 bottom-4 w-10 h-10 rounded transition-all duration-300 bg-primary-500  text-white items-center justify-center z-999"><i class="bi bi-arrow-up-short text-2xl"></i></a>

        <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
    </body>
</html>

@props(['where' => 'desktop'])
@php
    $class = match($where) {
        'mobile' => 'site-logo flex items-center mr-4 text-xl',
        'offcanvas' => 'site-logo in-offcanvas flex items-center mr-4 text-xl',
        default => 'site-logo hidden lg:flex items-center mr-4 text-xl',
    };
    $logo_url = config('site.logo');
    $site_title = config('app.name');
@endphp

<a {{ $attributes->merge(['class' => $class]) }} href="/">
    <h2 class="text-2xl font-semibold">
        <img class="inline-block h-auto mr-2" src="{{ $logo_url }}" alt="{{ $site_title }}">
    </h2>
</a>
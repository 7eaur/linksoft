<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session('rtl', app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}" class="{{ session('rtl', app()->getLocale() === 'ar') ? 'rtl' : '' }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ getFile($basicControl->favicon_driver, $basicControl->favicon) }}" rel="icon">
    <title>@lang(basicControl()->site_title) | @if (isset($pageSeo['page_title']))
            @lang($pageSeo['page_title'])
        @else
            @yield('title')
        @endif
    </title>
    @include('seo')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include(template() . 'partials.style')

    @include('layouts.locale-styles')
    <link rel="stylesheet" href="{{ asset('assets/brand/update-card/storefront.css') }}">
    <script src="{{ asset('assets/brand/update-card/storefront.js') }}" defer></script>
</head>

<body class="uc-storefront uc-storefront--light">
<div class="">
    @include(template() . 'partials.nav')

    @yield('content')

    @include(template() . 'sections.footer')
    @include(template() . 'partials.script')
    @stack('extra_scripts')
    @yield('scripts')
    @include(template() . 'partials.flash-message')
    @include('plugins')

    @include(template().'partials.cookie')


</body>

</html>

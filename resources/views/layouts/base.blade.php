{{-- View: layouts/base. @author abdullah --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings->t('site_name'))</title>
    <meta name="description" content="@yield('description', $settings->t('slogan'))">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ $settings->fontUrl() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    @stack('styles')
    <style>{!! $settings->themeCss() !!}</style>
</head>
<body class="@yield('body-class')">
    @yield('body')
    @stack('scripts')
</body>
</html>

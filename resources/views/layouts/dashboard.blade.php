{{-- View: layouts/dashboard. @author abdullah --}}
@extends('layouts.base')
@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/js/dashboard.js') }}" defer></script>@endpush
@section('body-class', 'dash')
@section('body')
    <aside class="side" id="side">
        <a class="side__brand" href="{{ route('dashboard') }}"><img src="{{ $settings->get('logo_light') }}" alt="" height="40"><span>{{ $settings->get('site_name') }}</span></a>
        <nav>@include(auth()->user()->isStaff() ? 'partials.nav-admin' : 'partials.nav-student')</nav>
    </aside>
    <div class="main">
        <header class="main__bar">
            <button type="button" class="side-toggle" data-toggle="#side">القائمة</button>
            <h1>@yield('title')</h1>
            <div class="main__user">
                <a href="/" target="_blank" rel="noopener">عرض الموقع</a>
                <a href="{{ route('account') }}">{{ auth()->user()->name }}</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn--outline btn--small">خروج</button></form>
            </div>
        </header>
        <main class="main__body">
            @include('partials.flash')
            @if (auth()->user()->isStaff() && ! auth()->user()->hasTwoFactor())
                <div class="alert alert--warn">لحماية لوحة الإدارة <a href="{{ route('account') }}">فعّل التحقق بخطوتين</a>.</div>
            @endif
            @yield('content')
        </main>
    </div>
@endsection

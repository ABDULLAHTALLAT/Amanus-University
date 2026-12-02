{{-- View: layouts/auth. @author abdullah --}}
@extends('layouts.base')
@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">@endpush
@section('body-class', 'auth')
@section('body')
    <main class="auth__box">
        <a href="/"><img src="{{ $settings->get('logo') }}" alt="{{ $settings->get('site_name') }}" height="72"></a>
        @include('partials.flash')
        @yield('content')
    </main>
@endsection

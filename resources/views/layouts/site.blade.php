{{-- View: layouts/site. @author abdullah --}}
@extends('layouts.base')

@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/js/site.js') }}" defer></script>@endpush

@section('body')
    <a class="skip" href="#content">{{ __('تجاوز إلى المحتوى') }}</a>
    @include('partials.header')
    <main id="content">@yield('content')</main>
    @include('partials.footer')
@endsection

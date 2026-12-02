{{-- View: auth/two-factor. @author abdullah --}}
@extends('layouts.auth')
@section('title', __('التحقق بخطوتين'))
@section('content')
    <h1>{{ __('التحقق بخطوتين') }}</h1>
    <form method="post" action="{{ route('two-factor.challenge') }}" class="stack">
        @csrf
        <label>{{ __('رمز تطبيق المصادقة أو أحد رموز الاسترداد') }}<input name="code" required autofocus autocomplete="one-time-code" dir="ltr"></label>
        <button class="btn btn--solid">{{ __('تحقق') }}</button>
    </form>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="link">{{ __('تسجيل الخروج') }}</button></form>
@endsection

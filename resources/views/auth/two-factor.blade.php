{{-- View: auth/two-factor. @author abdullah --}}
@extends('layouts.auth')
@section('title', 'التحقق بخطوتين')
@section('content')
    <h1>التحقق بخطوتين</h1>
    <form method="post" action="{{ route('two-factor.challenge') }}" class="stack">
        @csrf
        <label>رمز تطبيق المصادقة أو أحد رموز الاسترداد<input name="code" required autofocus autocomplete="one-time-code" dir="ltr"></label>
        <button class="btn btn--solid">تحقق</button>
    </form>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="link">تسجيل الخروج</button></form>
@endsection

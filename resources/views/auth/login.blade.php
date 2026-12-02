{{-- View: auth/login. @author abdullah --}}
@extends('layouts.auth')
@section('title', 'تسجيل الدخول')
@section('content')
    <h1>تسجيل الدخول</h1>
    <form method="post" action="{{ route('login') }}" class="stack">
        @csrf
        <label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr"></label>
        <label>كلمة المرور<input type="password" name="password" required autocomplete="current-password" dir="ltr"></label>
        <button class="btn btn--solid">دخول</button>
    </form>
    <p class="muted">نسيت كلمة المرور؟ راجع إدارة الجامعة للحصول على كلمة مرور مؤقتة.</p>
@endsection

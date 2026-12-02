{{-- View: account. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'حسابي والحماية')
@section('content')
    <div class="grid grid--2">
        <section class="panel">
            <h2>تغيير كلمة المرور</h2>
            <form method="post" action="{{ route('account.password') }}" class="stack">
                @csrf @method('PUT')
                <label>كلمة المرور الحالية<input type="password" name="current_password" required autocomplete="current-password" dir="ltr"></label>
                <label>كلمة المرور الجديدة<input type="password" name="password" required autocomplete="new-password" dir="ltr"></label>
                <label>تأكيد كلمة المرور<input type="password" name="password_confirmation" required autocomplete="new-password" dir="ltr"></label>
                <p class="muted">10 أحرف على الأقل، تتضمن حرفاً كبيراً وصغيراً ورقماً ورمزاً.</p>
                <button class="btn btn--solid">حفظ كلمة المرور</button>
            </form>
        </section>
        <section class="panel">
            <h2>التحقق بخطوتين</h2>
            @if (session('recovery_codes'))
                <div class="alert alert--warn">
                    <p>احفظ رموز الاسترداد الآن، فلن تظهر مرة أخرى. كل رمز يُستخدم مرة واحدة.</p>
                    <pre dir="ltr">{{ implode("\n", session('recovery_codes')) }}</pre>
                </div>
            @endif
            @if ($pendingSecret)
                <p>أضف هذا المفتاح يدوياً في Google Authenticator أو أي تطبيق مشابه:</p>
                <pre dir="ltr">{{ trim(chunk_split($pendingSecret, 4, ' ')) }}</pre>
                <p><a href="{{ $otpUri }}">فتح في تطبيق المصادقة</a></p>
                <form method="post" action="{{ route('two-factor.confirm') }}" class="stack">
                    @csrf
                    <label>الرمز المكوّن من 6 أرقام<input name="code" inputmode="numeric" maxlength="6" required dir="ltr"></label>
                    <button class="btn btn--solid">تأكيد التفعيل</button>
                </form>
            @else
                <p>{{ $user->hasTwoFactor() ? 'مفعّل على حسابك.' : 'غير مفعّل. يضيف طبقة حماية حتى لو تسرّبت كلمة المرور.' }}</p>
                <form method="post" action="{{ route($user->hasTwoFactor() ? 'two-factor.disable' : 'two-factor.enable') }}" class="stack">
                    @csrf
                    @if ($user->hasTwoFactor()) @method('DELETE') @endif
                    <label>كلمة المرور الحالية<input type="password" name="current_password" required dir="ltr"></label>
                    <button class="btn {{ $user->hasTwoFactor() ? 'btn--danger' : 'btn--solid' }}">{{ $user->hasTwoFactor() ? 'إيقاف التحقق بخطوتين' : 'بدء التفعيل' }}</button>
                </form>
            @endif
        </section>
    </div>
@endsection

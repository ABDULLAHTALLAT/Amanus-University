{{-- View: portal/dashboard. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'أهلاً، '.$student->name)
@section('content')
    <section class="idcard">
        <div><span>الرقم الجامعي</span><strong dir="ltr">{{ $student->student_number }}</strong></div>
        <div><span>الفرع الدراسي</span><strong>{{ $student->program?->name ?? '—' }}</strong></div>
        <div><span>السنة الدراسية</span><strong>{{ $student->study_year ?? '—' }}</strong></div>
        <div><span>البريد</span><strong dir="ltr">{{ $student->email }}</strong></div>
    </section>
    @include('portal.summary')
    <div class="grid grid--main">
        <section class="panel">
            <h2>أحدث العلامات</h2>
            @include('portal.grade-table', ['rows' => $latest])
        </section>
        <div>
            <section class="panel">
                <h2>دفعات مستحقة</h2>
                <ul class="list">
                    @forelse ($due as $payment)
                        <li><span>{{ $payment->title }}</span><strong dir="ltr">{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</strong></li>
                    @empty
                        <li>لا توجد دفعات مستحقة.</li>
                    @endforelse
                </ul>
            </section>
            <section class="panel">
                <h2>إعلانات الجامعة</h2>
                <ul class="list">@foreach ($posts as $post)<li><a href="{{ route('post', $post->slug) }}">{{ $post->title }}</a></li>@endforeach</ul>
            </section>
        </div>
    </div>
@endsection

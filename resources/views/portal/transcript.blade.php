{{-- View: portal/transcript. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'كشف العلامات')
@section('content')
    <button type="button" class="btn btn--solid no-print" data-print>طباعة أو حفظ PDF</button>
    <section class="panel sheet">
        <header class="sheet__head">
            <img src="{{ $settings->get('logo') }}" alt="" height="64">
            <div><h2>{{ $settings->get('site_name') }}</h2><p>كشف علامات غير مصدّق</p></div>
        </header>
        <p>الطالب: <strong>{{ $student->name }}</strong>، الرقم الجامعي: <strong dir="ltr">{{ $student->student_number }}</strong>، الفرع: <strong>{{ $student->program?->name }}</strong></p>
        @foreach ($terms as $term => $rows)
            <h3>{{ $term }}</h3>
            @include('portal.grade-table', ['rows' => $rows])
        @endforeach
        <p>المعدل: <strong>{{ $summary['average'] ?? '—' }}</strong>، الساعات المنجزة: <strong>{{ $summary['hours'] }}</strong>، تاريخ الإصدار: {{ now()->format('Y/m/d') }}</p>
    </section>
@endsection

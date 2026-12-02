{{-- View: portal/documents. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'خطتي وجداولي')
@section('content')
    <section class="panel">
        <h2>الملفات</h2>
        <ul class="list">
            @forelse ($documents as $document)
                <li><span>{{ $document->title }}</span>@if ($document->file_path)<a href="/storage/{{ $document->file_path }}">تحميل</a>@else<span class="muted">لم يُرفع بعد</span>@endif</li>
            @empty
                <li>لا توجد ملفات.</li>
            @endforelse
        </ul>
    </section>
    @if ($program)
        @foreach ($program->courses->groupBy('study_year') as $year => $courses)
            <section class="panel">
                <h2>مقررات السنة {{ $year }}</h2>
                <div class="grid grid--2">
                    @foreach ($courses->groupBy('semester') as $semester => $list)
                        <div><h3>الفصل {{ $semester }}</h3><ul>@foreach ($list as $course)<li>{{ $course->name }}</li>@endforeach</ul></div>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif
@endsection

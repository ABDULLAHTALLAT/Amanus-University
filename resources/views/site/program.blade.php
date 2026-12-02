{{-- View: site/program. @author abdullah --}}
@extends('layouts.site')
@section('title', $program->name.' | '.$settings->t('site_name'))
@section('content')
    <div class="page-head"><div class="wrap"><h1>{{ $program->name }}</h1><p>{{ $program->summary }}</p></div></div>
    <div class="wrap section with-aside">
        <div>
            <div class="prose">{!! \App\Support\RichText::clean($program->body) !!}</div>
            <h2 class="section-title">{{ __('الخطة الدراسية') }}</h2>
            @foreach ($program->courses->groupBy('study_year') as $year => $courses)
                <details class="year" @if ($loop->first) open @endif>
                    <summary>{{ __('السنة') }} {{ $year }} <small>{{ $courses->count() }} {{ __('مقرراً') }}</small></summary>
                    <div class="year__terms">
                        @foreach ($courses->groupBy('semester') as $semester => $list)
                            <div>
                                <h3>{{ __('الفصل') }} {{ $semester === 1 ? __('الأول') : __('الثاني') }}</h3>
                                <ul>@foreach ($list as $course)<li>{{ $course->name }}</li>@endforeach</ul>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </div>
        <aside>
            <h2>{{ __('الكادر التدريسي') }}</h2>
            <ul class="faculty">
                @foreach ($program->facultyMembers as $member)
                    <li><strong>{{ $member->name }}</strong><span>{{ $member->qualification }}</span></li>
                @endforeach
            </ul>
            @foreach ($program->documents->whereNotNull('file_path') as $document)
                <a class="btn btn--outline" href="/storage/{{ $document->file_path }}">{{ __('تحميل') }}: {{ $document->title }}</a>
            @endforeach
        </aside>
    </div>
@endsection

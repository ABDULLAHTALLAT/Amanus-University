{{-- View: admin/dashboard. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'نظرة عامة')
@section('content')
    <div class="tiles">
        @foreach ($stats as $label => $value)<div class="tile"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>@endforeach
    </div>
    <div class="actions">
        <a class="btn btn--solid" href="{{ route('admin.pages.index') }}">تعديل صفحات الموقع</a>
        <a class="btn btn--outline" href="{{ route('admin.resources.create', 'posts') }}">إضافة خبر</a>
        @if (auth()->user()->isAdmin())<a class="btn btn--outline" href="{{ route('admin.resources.create', 'students') }}">إضافة طالب</a>@endif
    </div>
    @if (auth()->user()->isAdmin())
        <div class="grid grid--2">
            <section class="panel">
                <h2>توزيع الطلاب على الأفرع</h2>
                @php($max = max(1, $byProgram->max('count')))
                <ul class="bars">
                    @foreach ($byProgram as $row)
                        <li><span>{{ $row['name'] }}</span><b>{{ $row['count'] }}</b><i style="width:{{ round($row['count'] / $max * 100) }}%"></i></li>
                    @endforeach
                </ul>
            </section>
            <section class="panel">
                <h2>آخر العمليات</h2>
                <ul class="list">
                    @foreach ($logs as $log)
                        <li><span>{{ $log->user?->name ?? 'زائر' }}: <code>{{ $log->action }}</code></span><small>{{ $log->created_at?->diffForHumans() }}</small></li>
                    @endforeach
                </ul>
            </section>
        </div>
    @endif
@endsection

{{-- View: site/programs. @author abdullah --}}
@extends('layouts.site')
@section('title', __('الأفرع الدراسية').' | '.$settings->t('site_name'))
@section('content')
    <div class="page-head"><div class="wrap"><h1>{{ __('الأفرع الدراسية') }}</h1></div></div>
    <div class="wrap section">
        @foreach (['college' => __('الكليات'), 'institute' => __('المعاهد')] as $type => $label)
            <h2 class="section-title">{{ $label }}</h2>
            <div class="programs">
                @foreach ($programs->get($type, []) as $program)
                    <a class="program program--{{ $type }}" href="{{ route('program', $program->slug) }}">
                        @if ($program->image)<img src="{{ $program->image }}" alt="" loading="lazy">@endif
                        <div class="program__text"><h3>{{ $program->name }}</h3><p>{{ $program->summary }}</p></div>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection

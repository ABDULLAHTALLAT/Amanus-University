{{-- View: site/news. @author abdullah --}}
@extends('layouts.site')
@section('title', __('الأخبار').' | '.$settings->t('site_name'))
@section('content')
    <div class="page-head"><div class="wrap"><h1>{{ __('الأخبار والإعلانات') }}</h1></div></div>
    <div class="wrap section">
        <nav class="chips" aria-label="{{ __('التصنيفات') }}">
            <a href="{{ route('news') }}" @class(['is-active' => $category === ''])>{{ __('الكل') }}</a>
            @foreach ($categories as $item)
                <a href="{{ route('news', ['category' => $item]) }}" @class(['is-active' => $category === $item])>{{ $item }}</a>
            @endforeach
        </nav>
        <div class="posts">
            @forelse ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>{{ __('لا توجد منشورات في هذا التصنيف.') }}</p>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
@endsection

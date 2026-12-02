{{-- View: site/news. @author abdullah --}}
@extends('layouts.site')
@section('title', 'الأخبار | '.$settings->get('site_name'))
@section('content')
    <div class="page-head"><div class="wrap"><h1>الأخبار والإعلانات</h1></div></div>
    <div class="wrap section">
        <nav class="chips" aria-label="التصنيفات">
            <a href="{{ route('news') }}" @class(['is-active' => $category === ''])>الكل</a>
            @foreach ($categories as $item)
                <a href="{{ route('news', ['category' => $item]) }}" @class(['is-active' => $category === $item])>{{ $item }}</a>
            @endforeach
        </nav>
        <div class="posts">
            @forelse ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>لا توجد منشورات في هذا التصنيف.</p>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
@endsection

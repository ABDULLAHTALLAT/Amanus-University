{{-- View: site/post. @author abdullah --}}
@extends('layouts.site')
@section('title', $post->title.' | '.$settings->get('site_name'))
@section('description', $post->excerpt)
@section('content')
    <div class="page-head"><div class="wrap"><h1>{{ $post->title }}</h1><p>{{ $post->category }}، {{ $post->published_at?->format('Y/m/d') }}</p></div></div>
    <article class="wrap section article">
        @if ($post->image)<img src="{{ $post->image }}" alt="">@endif
        <div class="prose">{!! \App\Support\RichText::clean($post->body) !!}</div>
    </article>
@endsection

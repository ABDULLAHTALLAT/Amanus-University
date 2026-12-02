{{-- View: site/page. @author abdullah --}}
@extends('layouts.site')
@section('title', $page->is_home ? $settings->get('site_name') : $page->title.' | '.$settings->get('site_name'))
@section('description', $page->meta_description ?: $settings->get('slogan'))
@section('content')
    @include('blocks.sections', ['sections' => $sections])
@endsection

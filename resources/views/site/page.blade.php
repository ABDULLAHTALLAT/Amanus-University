{{-- View: site/page. @author abdullah --}}
@extends('layouts.site')
@section('title', $page->is_home ? $settings->t('site_name') : $page->title.' | '.$settings->t('site_name'))
@section('description', $page->meta_description ?: $settings->t('slogan'))
@section('content')
    @include('blocks.sections', ['sections' => $sections])
@endsection

{{-- View: admin/builder/canvas. @author abdullah --}}
@extends('layouts.base')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/canvas.css') }}">
@endpush
@section('body')
    <main id="canvas"></main>
@endsection

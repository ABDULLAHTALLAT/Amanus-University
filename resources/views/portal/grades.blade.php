{{-- View: portal/grades. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'علاماتي')
@section('content')
    @include('portal.summary')
    @forelse ($terms as $term => $rows)
        <section class="panel"><h2>{{ $term }}</h2>@include('portal.grade-table', ['rows' => $rows])</section>
    @empty
        <section class="panel">لم تُنشر أي علامات بعد.</section>
    @endforelse
@endsection

{{-- View: site/documents. @author abdullah --}}
@extends('layouts.site')
@section('title', $title.' | '.$settings->get('site_name'))
@section('content')
    <div class="page-head"><div class="wrap"><h1>{{ $title }}</h1></div></div>
    <div class="wrap section">
        <ul class="files">
            @forelse ($documents as $document)
                <li>
                    <div><strong>{{ $document->title }}</strong><span>{{ $document->academic_year }}</span></div>
                    @if ($document->file_path)
                        <a class="btn btn--solid btn--small" href="/storage/{{ $document->file_path }}">تحميل PDF</a>
                    @else
                        <em>لم يُرفع الملف بعد</em>
                    @endif
                </li>
            @empty
                <li>لا توجد ملفات حالياً.</li>
            @endforelse
        </ul>
    </div>
@endsection

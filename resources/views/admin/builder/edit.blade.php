{{-- View: admin/builder/edit. @author abdullah --}}
@extends('layouts.base')
@section('title', 'محرر: '.$page->title)
@section('body-class', 'builder')
@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/builder.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/js/builder.js') }}" defer></script>@endpush
@section('body')
    <header class="bar">
        <a href="{{ route('admin.pages.index') }}">خروج من المحرر</a>
        <strong>{{ $page->title }}</strong>
        <div class="bar__group" role="group" aria-label="حجم المعاينة">
            <button type="button" data-device="100%" class="is-active">كمبيوتر</button>
            <button type="button" data-device="820px">لوحي</button>
            <button type="button" data-device="390px">موبايل</button>
        </div>
        <div class="bar__group">
            <button type="button" id="undo" title="تراجع (Ctrl+Z)">تراجع</button>
            <button type="button" id="redo" title="إعادة (Ctrl+Y)">إعادة</button>
        </div>
        <span id="notice" role="status" aria-live="polite">{{ session('status') }}</span>
        <button type="button" id="save" class="action">حفظ مسودة</button>
        <button type="button" id="publish" class="action action--primary">نشر</button>
    </header>
    <div class="workspace">
        <aside class="panel">
            <div class="tabs">
                <button type="button" data-tab="elements" class="is-active">العناصر</button>
                <button type="button" data-tab="settings">الإعدادات</button>
                <button type="button" data-tab="history">النسخ</button>
            </div>
            <div data-pane="elements">
                <h2>أضف قسماً جديداً</h2>
                <div class="layouts">
                    @foreach ([1 => 'عمود', 2 => 'عمودان', 3 => '3 أعمدة', 4 => '4 أعمدة'] as $count => $label)
                        <button type="button" data-add-section="{{ $count }}">{{ $label }}</button>
                    @endforeach
                </div>
                <h2>اسحب العنصر إلى الصفحة</h2>
                <div id="palette" class="palette"></div>
            </div>
            <div data-pane="settings" hidden><div id="inspector"><p class="hint">اضغط على أي عنصر أو قسم في الصفحة لتعديله.</p></div></div>
            <div data-pane="history" hidden>
                <h2>النسخ المنشورة السابقة</h2>
                @forelse ($revisions as $revision)
                    <form method="post" action="{{ route('admin.builder.restore', [$page, $revision]) }}" class="revision">
                        @csrf
                        <span>{{ $revision->created_at->format('Y-m-d H:i') }}<br><small>{{ $revision->user?->name }}</small></span>
                        <button>استعادة</button>
                    </form>
                @empty
                    <p class="hint">تظهر النسخ هنا بعد أول عملية نشر.</p>
                @endforelse
            </div>
        </aside>
        <div class="stage"><iframe id="preview" title="معاينة الصفحة" src="{{ route('admin.builder.canvas', $page) }}"></iframe></div>
    </div>
    {{-- Data only. JSON_HEX_TAG keeps page content from closing the element. --}}
    <script type="application/json" id="builder-config">{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

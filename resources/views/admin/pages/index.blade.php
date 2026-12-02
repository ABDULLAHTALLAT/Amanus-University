{{-- View: admin/pages/index. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'الصفحات والمحرر المرئي')
@section('content')
    <section class="panel">
        <h2>صفحة جديدة</h2>
        <form method="post" action="{{ route('admin.pages.store') }}" class="form-grid">
            @csrf
            <label>عنوان الصفحة<input name="title" value="{{ old('title') }}" required></label>
            <label>الرابط المختصر<input name="slug" value="{{ old('slug') }}" required placeholder="مثال: admission" dir="ltr"></label>
            <div class="form-grid__wide"><button class="btn btn--solid">إنشاء وفتح المحرر</button></div>
        </form>
    </section>
    @foreach ($pages as $page)
        <section class="panel page-row">
            <div>
                <h2>{{ $page->title }}</h2>
                <span class="badge badge--{{ $page->published_at ? 'passed' : 'pending' }}">{{ $page->published_at ? 'منشورة' : 'مسودة' }}</span>
                @if ($page->is_home)<span class="badge">الصفحة الرئيسية</span>@endif
            </div>
            <div class="actions">
                <a class="btn btn--solid btn--small" href="{{ route('admin.builder.edit', $page) }}">فتح المحرر المرئي</a>
                @if ($page->published_at)<a class="btn btn--outline btn--small" href="{{ $page->url() }}" target="_blank" rel="noopener">عرض</a>@endif
                @unless ($page->is_home)
                    <form method="post" action="{{ route('admin.pages.home', $page) }}">@csrf<button class="link">تعيين كرئيسية</button></form>
                    <form method="post" action="{{ route('admin.pages.unpublish', $page) }}">@csrf<button class="link">إلغاء النشر</button></form>
                    <form method="post" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="حذف الصفحة نهائياً؟">@csrf @method('DELETE')<button class="link link--danger">حذف</button></form>
                @endunless
            </div>
            <details class="page-row__settings">
                <summary>إعدادات الصفحة</summary>
                <form method="post" action="{{ route('admin.pages.update', $page) }}" class="form-grid">
                    @csrf @method('PUT')
                    <label>العنوان<input name="title" value="{{ $page->title }}" required></label>
                    <label>الرابط المختصر<input name="slug" value="{{ $page->slug }}" required dir="ltr"></label>
                    <label class="form-grid__wide">وصف محركات البحث<input name="meta_description" value="{{ $page->meta_description }}" maxlength="300"></label>
                    <div class="form-grid__wide"><button class="btn btn--outline btn--small">حفظ الإعدادات</button></div>
                </form>
            </details>
        </section>
    @endforeach
@endsection

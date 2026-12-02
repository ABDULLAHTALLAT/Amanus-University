{{-- View: admin/media. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'مكتبة الوسائط')
@section('content')
    <section class="panel">
        <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="actions">
            @csrf
            <input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.gif,.pdf" aria-label="ملف للرفع">
            <button class="btn btn--solid">رفع الملف</button>
            <span class="muted">صور أو PDF حتى 8 ميغابايت.</span>
        </form>
    </section>
    <div class="media">
        @forelse ($items as $item)
            <figure>
                @if (str_starts_with($item->mime, 'image/'))<img src="{{ $item->url() }}" alt="" loading="lazy">@else<div class="media__pdf">PDF</div>@endif
                <figcaption>{{ $item->original_name }}</figcaption>
                <button type="button" class="link" data-copy="{{ $item->url() }}">نسخ الرابط</button>
                <form method="post" action="{{ route('admin.media.destroy', $item) }}" data-confirm="حذف الملف؟ قد يكون مستخدماً في صفحة.">@csrf @method('DELETE')<button class="link link--danger">حذف</button></form>
            </figure>
        @empty
            <p>المكتبة فارغة. ارفع أول ملف من الأعلى.</p>
        @endforelse
    </div>
    {{ $items->links() }}
@endsection

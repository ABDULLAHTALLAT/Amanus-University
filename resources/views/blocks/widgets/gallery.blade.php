{{-- View: blocks/widgets/gallery. @author abdullah --}}
<div class="gallery">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 2) as [$src, $alt])
        @if ($safe = \App\Support\SafeUrl::image($src))<img src="{{ $safe }}" alt="{{ $alt }}" loading="lazy">@endif
    @endforeach
</div>
@if ($editing && ! trim($p['items']))<div class="placeholder">أضف روابط الصور من لوحة الإعدادات</div>@endif

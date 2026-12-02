{{-- View: blocks/widgets/image. @author abdullah --}}
@if ($p['src'])
    @if ($p['link'])<a href="{{ $p['link'] }}">@endif
    <img class="w-image" src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" loading="lazy" style="width:{{ (int) $p['width'] }}%;border-radius:{{ (int) $p['radius'] }}px">
    @if ($p['link'])</a>@endif
@elseif ($editing)
    <div class="placeholder">اختر صورة من لوحة الإعدادات</div>
@endif

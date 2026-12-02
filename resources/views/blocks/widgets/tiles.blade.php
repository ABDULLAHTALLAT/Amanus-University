{{-- View: blocks/widgets/tiles. @author abdullah --}}
{{-- Photo tiles. Image addresses are validated again when printed. --}}
@if ($p['title'])
    <div class="center-head">
        <h2 class="section-title">{{ $p['title'] }}</h2>
        @if ($p['subtitle'])<p>{{ $p['subtitle'] }}</p>@endif
    </div>
@endif
<div class="tiles">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 4) as [$title, $text, $image, $url])
        <a class="tile" href="{{ \App\Support\SafeUrl::link($url) ?: '#' }}">
            @if ($safe = \App\Support\SafeUrl::image($image))<img src="{{ $safe }}" alt="" loading="lazy">@endif
            <span class="tile__text"><strong>{{ $title }}</strong><small>{{ $text }}</small></span>
        </a>
    @endforeach
</div>
@if ($editing && ! trim($p['items']))<div class="placeholder">أضف البطاقات من لوحة الإعدادات</div>@endif

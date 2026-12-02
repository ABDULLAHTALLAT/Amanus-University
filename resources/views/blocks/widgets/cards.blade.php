{{-- View: blocks/widgets/cards. @author abdullah --}}
<div class="cards">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 3) as [$title, $text, $url])
        <a class="card" href="{{ \App\Support\SafeUrl::link($url) ?: '#' }}"><h3>{{ $title }}</h3><p>{{ $text }}</p></a>
    @endforeach
</div>

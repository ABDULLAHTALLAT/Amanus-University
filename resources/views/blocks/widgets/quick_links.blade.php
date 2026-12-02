{{-- View: blocks/widgets/quick_links. @author abdullah --}}
<ul class="quick">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 3) as [$title, $text, $url])
        <li><a href="{{ \App\Support\SafeUrl::link($url) ?: '#' }}"><strong>{{ $title }}</strong><span>{{ $text }}</span></a></li>
    @endforeach
</ul>

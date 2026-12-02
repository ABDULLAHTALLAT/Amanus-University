{{-- View: partials/post-card. @author abdullah --}}
<article class="post-card">
    <a href="{{ route('post', $post->slug) }}">
        @if ($post->image)<img src="{{ $post->image }}" alt="" loading="lazy">@endif
        <div class="post-card__text">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->excerpt }}</p>
            <small>{{ $post->category }}، <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('Y/m/d') }}</time></small>
        </div>
    </a>
</article>

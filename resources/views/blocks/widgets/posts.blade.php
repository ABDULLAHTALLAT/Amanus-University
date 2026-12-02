{{-- View: blocks/widgets/posts. @author abdullah --}}
<div class="section-head">
    <h2 class="section-title">{{ $p['title'] }}</h2>
    <a href="{{ route('news') }}">{{ __('كافة المنشورات') }}</a>
</div>
<div class="posts">
    @foreach (\App\Models\Post::query()->published()->limit((int) $p['count'])->get() as $post)
        @include('partials.post-card', ['post' => $post])
    @endforeach
</div>

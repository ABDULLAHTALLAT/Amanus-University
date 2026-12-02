{{-- Moving announcement strip under the header. @author abdullah --}}
{{-- Items come from the "ticker" settings (one per line: text | link) plus the latest posts. --}}
@php
    $items = \App\Support\Blocks\Lines::parse($settings->t('ticker_items') ?: $settings->get('ticker_items'), 2);
    if ($settings->get('ticker_posts') === 'yes') {
        foreach ($tickerPosts as $post) {
            $items[] = [$post->title, route('post', $post->slug)];
        }
    }
@endphp
@if ($settings->get('ticker_enabled') === 'yes' && count($items))
    <div class="ticker" role="region" aria-label="{{ $settings->t('ticker_label') }}">
        <strong class="ticker__label">{{ $settings->t('ticker_label') }}</strong>
        <div class="ticker__view">
            {{-- The list is printed twice so the loop has no visible jump; the copy is hidden from screen readers. --}}
            <div class="ticker__track">
                @foreach ([false, true] as $copy)
                    <ul @if ($copy) aria-hidden="true" @endif>
                        @foreach ($items as [$text, $url])
                            <li>
                                @if (\App\Support\SafeUrl::link($url))
                                    <a href="{{ \App\Support\SafeUrl::link($url) }}" @if ($copy) tabindex="-1" @endif>{{ $text }}</a>
                                @else
                                    {{ $text }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
@endif

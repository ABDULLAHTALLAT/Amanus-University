{{-- View: partials/footer. @author abdullah --}}
{{-- Public footer. $footerPrograms and $footerPosts come from a view composer. --}}
<footer class="footer">
    <div class="wrap footer__grid">
        <div>
            <img src="{{ $settings->get('logo_light') }}" alt="{{ $settings->t('site_name') }}" height="88">
            <p>{{ $settings->t('slogan') }}</p>
            @include('partials.contact')
        </div>
        <div>
            <h2>{{ __('الأفرع الدراسية') }}</h2>
            <ul>
                @foreach ($footerPrograms as $program)
                    <li><a href="{{ route('program', $program->slug) }}">{{ $program->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2>{{ __('الخدمات الطلابية') }}</h2>
            <ul>
                <li><a href="{{ route('plans') }}">{{ __('الخطط الدرسية') }}</a></li>
                <li><a href="{{ route('schedules') }}">{{ __('الجداول الدراسية') }}</a></li>
                <li><a href="{{ route('calendar') }}">{{ __('التقويم الجامعي') }}</a></li>
                <li><a href="{{ route('news') }}">{{ __('الأخبار والإعلانات') }}</a></li>
                <li><a href="{{ route('login') }}">{{ __('بوابة الطالب') }}</a></li>
            </ul>
        </div>
        <div>
            <h2>{{ __('آخر المنشورات') }}</h2>
            <ul class="footer__posts">
                @foreach ($footerPosts as $post)
                    <li><a href="{{ route('post', $post->slug) }}">{{ $post->title }}</a><small>{{ $post->published_at?->format('Y/m/d') }}</small></li>
                @endforeach
            </ul>
        </div>
    </div>
    <p class="wrap footer__legal">{{ $settings->t('footer_text') }}</p>
</footer>

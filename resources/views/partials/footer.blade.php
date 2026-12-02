{{-- View: partials/footer. @author abdullah --}}
{{-- Public footer. $footerPrograms and $footerPosts come from a view composer. --}}
<footer class="footer">
    <div class="wrap footer__grid">
        <div>
            <img src="{{ $settings->get('logo_light') }}" alt="{{ $settings->get('site_name') }}" height="88">
            <p>{{ $settings->get('slogan') }}</p>
            @include('partials.contact')
        </div>
        <div>
            <h2>الأفرع الدراسية</h2>
            <ul>
                @foreach ($footerPrograms as $program)
                    <li><a href="{{ route('program', $program->slug) }}">{{ $program->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2>الخدمات الطلابية</h2>
            <ul>
                <li><a href="{{ route('plans') }}">الخطط الدرسية</a></li>
                <li><a href="{{ route('schedules') }}">الجداول الدراسية</a></li>
                <li><a href="{{ route('calendar') }}">التقويم الجامعي</a></li>
                <li><a href="{{ route('news') }}">الأخبار والإعلانات</a></li>
                <li><a href="{{ route('login') }}">بوابة الطالب</a></li>
            </ul>
        </div>
        <div>
            <h2>آخر المنشورات</h2>
            <ul class="footer__posts">
                @foreach ($footerPosts as $post)
                    <li><a href="{{ route('post', $post->slug) }}">{{ $post->title }}</a><small>{{ $post->published_at?->format('Y/m/d') }}</small></li>
                @endforeach
            </ul>
        </div>
    </div>
    <p class="wrap footer__legal">{{ $settings->get('footer_text') }}</p>
</footer>

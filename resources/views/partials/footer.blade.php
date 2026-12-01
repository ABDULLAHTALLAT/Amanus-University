<footer class="footer">
    <div class="wrap footer__grid">
        <div>
            <img src="{{ $settings->get('logo_light') }}" alt="{{ $settings->get('site_name') }}" height="64">
            <p>{{ $settings->get('slogan') }}</p>
        </div>
        <div>
            <h2>الخدمات الطلابية</h2>
            <ul>
                <li><a href="{{ route('plans') }}">الخطط الدرسية</a></li>
                <li><a href="{{ route('schedules') }}">الجداول الدراسية</a></li>
                <li><a href="{{ route('calendar') }}">التقويم الجامعي</a></li>
                <li><a href="{{ route('news') }}">الأخبار والإعلانات</a></li>
            </ul>
        </div>
        <div>
            <h2>تواصل معنا</h2>
            @include('partials.contact')
        </div>
    </div>
    <p class="wrap footer__legal">{{ $settings->get('footer_text') }}</p>
</footer>

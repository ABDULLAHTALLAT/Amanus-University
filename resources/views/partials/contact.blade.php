<ul class="contact">
    @if ($settings->get('address'))<li>{{ $settings->get('address') }}</li>@endif
    @if ($settings->get('phone'))<li><a href="tel:{{ $settings->get('phone') }}" dir="ltr">{{ $settings->get('phone') }}</a></li>@endif
    @if ($settings->get('email'))<li><a href="mailto:{{ $settings->get('email') }}">{{ $settings->get('email') }}</a></li>@endif
    <li class="contact__social">
        @foreach (['facebook' => 'فيسبوك', 'instagram' => 'إنستغرام', 'whatsapp' => 'واتساب', 'telegram' => 'تيليغرام', 'map_url' => 'الخريطة'] as $key => $label)
            @if ($settings->get($key))<a href="{{ $settings->get($key) }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>@endif
        @endforeach
    </li>
</ul>

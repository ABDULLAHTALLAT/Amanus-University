{{-- View: partials/header. @author abdullah --}}
{{-- Public header: information bar, logo and navigation. $menu comes from a view composer. --}}
<div class="infobar">
    <div class="wrap infobar__row">
        <ul>
            @if ($settings->get('phone'))<li><a href="tel:{{ $settings->get('phone') }}" dir="ltr">{{ $settings->get('phone') }}</a></li>@endif
            @if ($settings->t('address'))<li>{{ $settings->t('address') }}</li>@endif
        </ul>
        <ul>
            @foreach (['facebook' => __('فيسبوك'), 'instagram' => __('إنستغرام'), 'telegram' => __('تيليغرام'), 'whatsapp' => __('واتساب')] as $key => $label)
                @if ($settings->get($key))<li><a href="{{ $settings->get($key) }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a></li>@endif
            @endforeach
        </ul>
    </div>
</div>
<header class="topbar">
    <div class="wrap topbar__row">
        <a class="brand" href="/">
            <img src="{{ $settings->get('logo') }}" alt="" height="64">
            <span>{{ $settings->t('site_name') }}</span>
        </a>
        <button class="menu-toggle" type="button" data-toggle="#nav" aria-expanded="false" aria-controls="nav">{{ __('القائمة') }}</button>
        <nav id="nav" class="nav" aria-label="{{ __('القائمة الرئيسية') }}">
            <ul>
                @foreach ($menu as $item)
                    <li>
                        @if ($item->children->isNotEmpty())
                            <details class="drop">
                                <summary>{{ $item->label }}</summary>
                                <ul>
                                    @foreach ($item->children as $child)
                                        <li><a href="{{ $child->url }}">{{ $child->label }}</a></li>
                                    @endforeach
                                </ul>
                            </details>
                        @else
                            <a href="{{ $item->url }}">{{ $item->label }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
            <a class="btn btn--solid btn--small" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? __('لوحة التحكم') : __('بوابة الطالب') }}</a>
            <a class="lang-switch btn--small" href="{{ route('lang', app()->getLocale() === 'en' ? 'ar' : 'en') }}" hreflang="{{ app()->getLocale() === 'en' ? 'ar' : 'en' }}">{{ app()->getLocale() === 'en' ? 'العربية' : 'English' }}</a>
        </nav>
    </div>
</header>
@include('partials.ticker')

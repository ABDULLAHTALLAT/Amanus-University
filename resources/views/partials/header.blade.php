{{-- View: partials/header. @author abdullah --}}
{{-- Public header: information bar, logo and navigation. $menu comes from a view composer. --}}
@if ($settings->get('announcement'))
    <a class="announce" href="{{ $settings->get('announcement_url') ?: '#' }}">{{ $settings->get('announcement') }}</a>
@endif
<div class="infobar">
    <div class="wrap infobar__row">
        <ul>
            @if ($settings->get('phone'))<li><a href="tel:{{ $settings->get('phone') }}" dir="ltr">{{ $settings->get('phone') }}</a></li>@endif
            @if ($settings->get('address'))<li>{{ $settings->get('address') }}</li>@endif
        </ul>
        <ul>
            @foreach (['facebook' => 'فيسبوك', 'instagram' => 'إنستغرام', 'telegram' => 'تيليغرام', 'whatsapp' => 'واتساب'] as $key => $label)
                @if ($settings->get($key))<li><a href="{{ $settings->get($key) }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a></li>@endif
            @endforeach
        </ul>
    </div>
</div>
<header class="topbar">
    <div class="wrap topbar__row">
        <a class="brand" href="/">
            <img src="{{ $settings->get('logo') }}" alt="" height="64">
            <span>{{ $settings->get('site_name') }}</span>
        </a>
        <button class="menu-toggle" type="button" data-toggle="#nav" aria-expanded="false" aria-controls="nav">القائمة</button>
        <nav id="nav" class="nav" aria-label="القائمة الرئيسية">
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
            <a class="btn btn--solid btn--small" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'لوحة التحكم' : 'بوابة الطالب' }}</a>
        </nav>
    </div>
</header>

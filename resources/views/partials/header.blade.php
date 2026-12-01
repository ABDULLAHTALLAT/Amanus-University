@php($menu = \App\Models\MenuItem::query()->whereNull('parent_id')->where('is_active', true)->with('children')->orderBy('sort_order')->get())
@if ($settings->get('announcement'))
    <a class="announce" href="{{ $settings->get('announcement_url') ?: '#' }}">{{ $settings->get('announcement') }}</a>
@endif
<header class="topbar">
    <div class="wrap topbar__row">
        <a class="brand" href="/">
            <img src="{{ $settings->get('logo') }}" alt="" height="48">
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

{{-- View: blocks/widgets/about. @author abdullah --}}
{{-- About block with a mission / vision switcher (behaviour lives in site.js). --}}
<div class="about">
    <div class="about__art">
        @if ($p['image'])<img src="{{ $p['image'] }}" alt="" loading="lazy">@endif
        @if ($p['badge_number'])
            <div class="badge-card badge-card--sand"><strong>{{ $p['badge_number'] }}</strong><span>{{ $p['badge_label'] }}</span></div>
        @endif
    </div>
    <div class="about__copy" data-tabs>
        <h2 class="section-title" @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h2>
        <p>{{ $p['text'] }}</p>
        <div class="tabs" role="tablist">
            <button type="button" role="tab" aria-selected="true" data-tab-target="mission">{{ __('الرسالة') }}</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="vision">{{ __('الرؤية') }}</button>
        </div>
        <div class="tabpanel" data-tab-panel="mission" role="tabpanel">{{ $p['mission'] }}</div>
        <div class="tabpanel" data-tab-panel="vision" role="tabpanel">{{ $p['vision'] }}</div>
        @if ($p['button_label'])<a class="btn btn--solid" href="{{ $p['button_url'] ?: '#' }}">{{ $p['button_label'] }}</a>@endif
    </div>
</div>

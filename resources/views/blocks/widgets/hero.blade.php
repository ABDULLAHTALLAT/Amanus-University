{{-- Hero banner. @author abdullah --}}
<div class="hero">
    <div class="wrap hero__grid">
        <div class="hero__copy">
            @if ($p['chip'])<span class="hero__chip">{{ $p['chip'] }}</span>@endif
            <h1 @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h1>
            <p @if ($editing) data-edit="subtitle" @endif>{{ $p['subtitle'] }}</p>
            <div class="hero__actions">
                @if ($p['primary_label'])<a class="btn btn--accent" href="{{ $p['primary_url'] ?: '#' }}">{{ $p['primary_label'] }}</a>@endif
                @if ($p['secondary_label'])<a class="btn btn--ghost" href="{{ $p['secondary_url'] ?: '#' }}">{{ $p['secondary_label'] }}</a>@endif
            </div>
        </div>
        @if ($p['image'])
            <figure class="hero__art">
                <img src="{{ $p['image'] }}" alt="" fetchpriority="high">
                @if ($p['badge_number'])
                    <figcaption class="badge-card"><strong>{{ $p['badge_number'] }}</strong><span>{{ $p['badge_label'] }}</span></figcaption>
                @endif
            </figure>
        @endif
    </div>
    {{-- Mountain ridge taken from the university crest; it blends the hero into the page. --}}
    <svg class="hero__ridge" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 120V84L130 36l110 46 120-74 150 88 130-52 150 78 140-92 120 64 150-48V120Z"/>
    </svg>
</div>

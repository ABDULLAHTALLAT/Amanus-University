<div class="hero">
    @if ($p['image'])<img class="hero__photo" src="{{ $p['image'] }}" alt="">@endif
    <div class="wrap hero__grid {{ $p['show_programs'] === 'yes' ? '' : 'hero__grid--single' }}">
        <div class="hero__copy">
            <h1 @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h1>
            <p @if ($editing) data-edit="subtitle" @endif>{{ $p['subtitle'] }}</p>
            <div class="hero__actions">
                @if ($p['primary_label'])<a class="btn btn--accent" href="{{ $p['primary_url'] ?: '#' }}">{{ $p['primary_label'] }}</a>@endif
                @if ($p['secondary_label'])<a class="btn btn--ghost" href="{{ $p['secondary_url'] ?: '#' }}">{{ $p['secondary_label'] }}</a>@endif
            </div>
        </div>
        @if ($p['show_programs'] === 'yes')
            <nav class="chart" aria-label="الأفرع الدراسية">
                @foreach (\App\Models\Program::query()->active()->get() as $program)
                    <a href="{{ route('program', $program->slug) }}">
                        <span>{{ $program->name }}</span>
                        <small>{{ $program->years === 2 ? 'سنتان' : $program->years.' سنوات' }}</small>
                    </a>
                @endforeach
            </nav>
        @endif
    </div>
    {{-- Signature element: a heartbeat trace for a health sciences university. --}}
    <svg class="pulse" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 70H250l18-12 18 12h34l12 18 22-76 24 98 16-40h40q22-34 44 0H760l18-12 18 12h34l12 18 22-76 24 98 16-40h40q22-34 44 0H1200"/>
    </svg>
</div>

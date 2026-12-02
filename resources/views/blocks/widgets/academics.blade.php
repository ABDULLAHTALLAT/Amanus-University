{{-- View: blocks/widgets/academics. @author abdullah --}}
{{-- Colleges and institutes come from the database; the third column is a free list. --}}
@php
    $programs = \App\Models\Program::query()->active()->get()->groupBy('type');
    $services = \App\Support\Blocks\Lines::parse($p['services'], 2);
@endphp
<div class="academics">
    <div class="academics__head">
        <h2 class="section-title" @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h2>
        @if ($p['subtitle'])<p>{{ $p['subtitle'] }}</p>@endif
    </div>
    <div class="academics__cols">
        @foreach (['college' => __('الكليات (4 سنوات)'), 'institute' => __('المعاهد (سنتان)')] as $type => $heading)
            <section class="acad">
                <h3>{{ $heading }}</h3>
                <ul>
                    @foreach ($programs->get($type, []) as $program)
                        <li><a href="{{ route('program', $program->slug) }}">{{ $program->name }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endforeach
        <section class="acad">
            <h3>{{ $p['services_title'] }}</h3>
            <ul>
                @foreach ($services as [$label, $url])
                    <li><a href="{{ \App\Support\SafeUrl::link($url) ?: '#' }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </section>
    </div>
</div>

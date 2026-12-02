{{-- View: blocks/widgets/programs. @author abdullah --}}
@if ($p['title'])<h2 class="section-title" @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h2>@endif
<div class="programs">
    @foreach (\App\Models\Program::query()->active()->when($p['type'] !== 'all', fn ($q) => $q->where('type', $p['type']))->get() as $program)
        <a class="program program--{{ $program->type }}" href="{{ route('program', $program->slug) }}">
            @if ($program->image)<img src="{{ $program->image }}" alt="" loading="lazy">@endif
            <div class="program__text">
                <h3>{{ $program->name }}</h3>
                <p>{{ $program->summary }}</p>
            </div>
        </a>
    @endforeach
</div>

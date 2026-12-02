{{-- View: blocks/widgets/faculty. @author abdullah --}}
{{-- Teaching staff card grid; the avatar shows the first letter of the name. --}}
<h2 class="section-title">{{ $p['title'] }}</h2>
<div class="staff">
    @foreach (\App\Models\FacultyMember::query()->with('programs')->orderBy('sort_order')->limit((int) $p['count'])->get() as $member)
        <article class="staff__card">
            <span class="staff__avatar" aria-hidden="true">{{ mb_substr(preg_replace('/^(د\.|أ\.|م\.)\s*/u', '', $member->name), 0, 1) }}</span>
            <h3>{{ $member->name }}</h3>
            <p>{{ $member->qualification }}</p>
        </article>
    @endforeach
</div>

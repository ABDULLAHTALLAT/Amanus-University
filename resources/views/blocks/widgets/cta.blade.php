{{-- View: blocks/widgets/cta. @author abdullah --}}
{{-- Call to action band. The background photo (optional) sits under a navy overlay. --}}
<div class="cta" @if ($p['image']) style="background-image:linear-gradient(rgba(20,38,61,.9),rgba(20,38,61,.9)),url('{{ $p['image'] }}')" @endif>
    <div>
        <h2 @if ($editing) data-edit="title" @endif>{{ $p['title'] }}</h2>
        <p>{{ $p['text'] }}</p>
    </div>
    @if ($p['button_label'])<a class="btn btn--accent" href="{{ $p['button_url'] ?: '#' }}">{{ $p['button_label'] }}</a>@endif
</div>

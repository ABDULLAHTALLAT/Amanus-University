{{-- View: blocks/widgets/stats. @author abdullah --}}
<dl class="stats">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 2) as [$number, $label])
        <div><dt>{{ $label }}</dt><dd dir="ltr">{{ $number }}</dd></div>
    @endforeach
</dl>

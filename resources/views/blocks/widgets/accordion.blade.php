{{-- View: blocks/widgets/accordion. @author abdullah --}}
<div class="accordion">
    @foreach (\App\Support\Blocks\Lines::parse($p['items'], 2) as [$question, $answer])
        <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
    @endforeach
</div>

{{-- View: blocks/widgets/text. @author abdullah --}}
{{-- Cleaned by the allow-list sanitiser again at output time. --}}
<div class="prose" style="text-align:{{ $p['align'] }};@if ($p['color'])color:{{ $p['color'] }};@endif">{!! \App\Support\RichText::clean($p['html']) !!}</div>

{{-- View: blocks/widgets/heading. @author abdullah --}}
@php($tag = $p['level'])
<{{ $tag }} class="w-heading" style="text-align:{{ $p['align'] }};--size:{{ (int) $p['size'] }}px;@if ($p['color'])color:{{ $p['color'] }};@endif" @if ($editing) data-edit="text" @endif>{{ $p['text'] }}</{{ $tag }}>

{{-- View: blocks/sections. @author abdullah --}}
@foreach ($sections as $section)
    @php
        $set = $section['settings'];
        $style = implode(';', array_filter([
            $set['background'] ? 'background-color:'.$set['background'] : '',
            $set['background_image'] ? 'background-image:url("'.$set['background_image'].'");background-size:cover;background-position:center' : '',
            $set['text_color'] ? 'color:'.$set['text_color'].';--text-override:'.$set['text_color'] : '',
            'padding-block:'.(int) $set['padding'].'px',
        ]));
    @endphp
    <section class="block {{ $set['text_color'] ? 'block--tinted' : '' }}" style="{{ $style }}" @if (! empty($editing)) data-section="{{ $section['id'] }}" @endif>
        <div class="{{ $set['width'] === 'full' ? 'block__full' : 'wrap' }} cols cols--{{ count($section['columns']) }}">
            @foreach ($section['columns'] as $index => $column)
                <div class="col" @if (! empty($editing)) data-column="{{ $index }}" @endif>
                    @foreach ($column as $widget)
                        <div class="widget widget--{{ $widget['type'] }}" @if (! empty($editing)) data-widget="{{ $widget['id'] }}" draggable="true" @endif>
                            @includeIf('blocks.widgets.'.$widget['type'], ['p' => \App\Support\Blocks\WidgetRegistry::localized(array_merge(\App\Support\Blocks\WidgetRegistry::defaults($widget['type']), $widget['props']), app()->getLocale()), 'editing' => ! empty($editing)])
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endforeach

{{-- View: partials/contact. @author abdullah --}}
{{-- Contact list shared by the footer and the contact widget. --}}
<ul class="contact">
    @if ($settings->get('address'))<li>{{ $settings->t('address') }}</li>@endif
    @if ($settings->get('phone'))<li><a href="tel:{{ $settings->get('phone') }}" dir="ltr">{{ $settings->get('phone') }}</a></li>@endif
    @if ($settings->get('email'))<li><a href="mailto:{{ $settings->get('email') }}">{{ $settings->get('email') }}</a></li>@endif
    @if ($settings->get('map_url'))<li><a href="{{ $settings->get('map_url') }}" target="_blank" rel="noopener noreferrer">{{ __('الموقع على الخريطة') }}</a></li>@endif
</ul>

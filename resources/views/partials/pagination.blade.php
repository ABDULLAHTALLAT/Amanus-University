{{-- View: partials/pagination. @author abdullah --}}
@if ($paginator->hasPages())
    <nav class="pager" aria-label="{{ __('الصفحات') }}">
        @if ($paginator->onFirstPage())<span>{{ __('السابق') }}</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('السابق') }}</a>@endif
        <span>{{ __('صفحة') }} {{ $paginator->currentPage() }} {{ __('من') }} {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('التالي') }}</a>@else<span>{{ __('التالي') }}</span>@endif
    </nav>
@endif

{{-- View: admin/settings. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'إعدادات الموقع والتصميم')
@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        @foreach ($groups as $group)
            <section class="panel">
                <h2>{{ $group['label'] }}</h2>
                <div class="form-grid">
                    @foreach ($group['fields'] as $key => $field)
                        @php($value = old($key, $settings->get($key)))
                        <label @class(['form-grid__wide' => $field[0] === 'textarea'])>{{ $field[1] }}
                            @if ($field[0] === 'select')
                                <select name="{{ $key }}">@foreach ($field[3] as $option => $label)<option value="{{ $option }}" @selected($value === $option)>{{ $label }}</option>@endforeach</select>
                            @elseif ($field[0] === 'textarea')
                                <textarea name="{{ $key }}" rows="4">{{ $value }}</textarea>
                            @else
                                <input type="{{ in_array($field[0], ['color', 'number'], true) ? $field[0] : 'text' }}" name="{{ $key }}" value="{{ $value }}" @if (in_array($field[0], ['url', 'image'], true)) dir="ltr" @endif>
                            @endif
                        </label>
                    @endforeach
                </div>
            </section>
        @endforeach
        <div class="savebar"><button class="btn btn--solid">حفظ كل الإعدادات</button></div>
    </form>
@endsection

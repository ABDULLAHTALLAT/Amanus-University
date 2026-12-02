{{-- View: admin/resources/field. @author abdullah --}}
@php
    $type = $field['type'];
    $current = $type === 'multiselect'
        ? old($name, $record?->{$field['relation']}->pluck('id')->all() ?? [])
        : old($name, $record ? data_get($record, $name) : ($field['default'] ?? null));
    if ($current instanceof \DateTimeInterface) { $current = $current->format('Y-m-d'); }
    if (in_array($type, ['password', 'file'], true)) { $current = null; }
@endphp
@if ($type === 'checkbox')
    <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($current)> {{ $field['label'] }}</label>
@else
    <label @class(['form-grid__wide' => in_array($type, ['textarea', 'richtext', 'multiselect'], true)])>{{ $field['label'] }}
        @if ($type === 'select')
            <select name="{{ $name }}">
                <option value="">اختر</option>
                @foreach ($field['options'] as $value => $label)<option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $label }}</option>@endforeach
            </select>
        @elseif ($type === 'multiselect')
            <select name="{{ $name }}[]" multiple size="8">
                @foreach ($field['options'] as $value => $label)<option value="{{ $value }}" @selected(in_array($value, (array) $current))>{{ $label }}</option>@endforeach
            </select>
        @elseif (in_array($type, ['textarea', 'richtext'], true))
            <textarea name="{{ $name }}" rows="{{ $type === 'richtext' ? 10 : 3 }}">{{ $current }}</textarea>
            @if ($type === 'richtext')<small class="muted">يُسمح بوسوم HTML البسيطة مثل الفقرات والقوائم والروابط.</small>@endif
        @elseif ($type === 'file')
            <input type="file" name="{{ $name }}" accept="application/pdf">
            @if ($record?->{$name})<small><a href="/storage/{{ $record->{$name} }}" target="_blank" rel="noopener">الملف الحالي</a></small>@endif
        @else
            <input type="{{ in_array($type, ['slug', 'image'], true) ? 'text' : $type }}" name="{{ $name }}" value="{{ $current }}"
                @isset($field['step']) step="{{ $field['step'] }}" @endisset
                @if ($type === 'slug') placeholder="يُولّد تلقائياً" @endif
                @if ($type === 'image') dir="ltr" placeholder="الصق رابطاً من مكتبة الوسائط" @endif
                @if ($type === 'password') autocomplete="new-password" dir="ltr" @endif>
        @endif
    </label>
@endif

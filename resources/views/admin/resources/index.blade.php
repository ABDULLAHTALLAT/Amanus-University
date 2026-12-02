{{-- View: admin/resources/index. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', $config['title'])
@section('content')
    <div class="actions actions--between">
        <form method="get" class="search" role="search">
            <input type="search" name="q" value="{{ $term }}" placeholder="ابحث..." aria-label="بحث">
            <button class="btn btn--outline btn--small">بحث</button>
        </form>
        <a class="btn btn--solid" href="{{ route('admin.resources.create', $config['key']) }}">إضافة {{ $config['singular'] }}</a>
    </div>
    @php($fields = $config['fields'](null))
    <section class="panel table-wrap">
        <table>
            <thead><tr>@foreach ($config['columns'] as $label)<th>{{ $label }}</th>@endforeach<th>إجراءات</th></tr></thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        @foreach (array_keys($config['columns']) as $column)
                            @php($value = data_get($record, $column))
                            <td>
                                @if (is_bool($value))<span class="badge badge--{{ $value ? 'passed' : 'failed' }}">{{ $value ? 'نعم' : 'لا' }}</span>
                                @elseif ($value instanceof \DateTimeInterface){{ $value->format('Y/m/d') }}
                                @elseif ($column === 'file_path'){{ $value ? 'مرفوع' : 'لا يوجد' }}
                                @elseif (isset($fields[$column]['options'][$value])){{ $fields[$column]['options'][$value] }}
                                @else{{ $value ?? '—' }}
                                @endif
                            </td>
                        @endforeach
                        <td class="row-actions">
                            <a href="{{ route('admin.resources.edit', [$config['key'], $record->id]) }}">تعديل</a>
                            <form method="post" action="{{ route('admin.resources.destroy', [$config['key'], $record->id]) }}" data-confirm="هل تريد الحذف نهائياً؟">
                                @csrf @method('DELETE')<button class="link link--danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($config['columns']) + 1 }}">لا توجد سجلات. أضف أول {{ $config['singular'] }} من الزر بالأعلى.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    {{ $records->links() }}
@endsection

{{-- View: admin/resources/form. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', ($record ? 'تعديل ' : 'إضافة ').$config['singular'])
@section('content')
    <section class="panel">
        <form method="post" enctype="multipart/form-data" class="form-grid" action="{{ $record ? route('admin.resources.update', [$config['key'], $record->id]) : route('admin.resources.store', $config['key']) }}">
            @csrf
            @if ($record) @method('PUT') @endif
            @foreach ($fields as $name => $field)
                @include('admin.resources.field')
            @endforeach
            <div class="form-grid__wide actions">
                <button class="btn btn--solid">{{ $record ? 'حفظ التعديلات' : 'إضافة' }}</button>
                <a class="btn btn--outline" href="{{ route('admin.resources.index', $config['key']) }}">إلغاء</a>
            </div>
        </form>
    </section>
@endsection

{{-- View: admin/activity. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'سجل النشاط')
@section('content')
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>الوقت</th><th>المستخدم</th><th>العملية</th><th>التفاصيل</th><th>عنوان IP</th></tr></thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr><td dir="ltr">{{ $log->created_at?->format('Y-m-d H:i') }}</td><td>{{ $log->user?->name ?? 'زائر' }}</td><td><code>{{ $log->action }}</code></td><td>{{ $log->subject }}</td><td dir="ltr">{{ $log->ip_address }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>
    {{ $logs->links() }}
@endsection

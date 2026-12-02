{{-- View: portal/payments. @author abdullah --}}
@extends('layouts.dashboard')
@section('title', 'الرسوم والدفعات')
@section('content')
    <section class="panel table-wrap">
        <table>
            <thead><tr><th>البيان</th><th>المبلغ</th><th>الاستحقاق</th><th>الحالة</th></tr></thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->title }}</td>
                        <td dir="ltr">{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</td>
                        <td>{{ $payment->due_date?->format('Y/m/d') ?? '—' }}</td>
                        <td><span class="badge badge--{{ $payment->paid_at ? 'passed' : 'pending' }}">{{ $payment->paid_at ? 'مدفوعة '.$payment->paid_at->format('Y/m/d') : 'غير مدفوعة' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4">لا توجد سجلات مالية.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

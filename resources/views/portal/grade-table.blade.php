{{-- View: portal/grade-table. @author abdullah --}}
<div class="table-wrap">
    <table>
        <thead><tr><th>المقرر</th><th>الساعات</th><th>عملي</th><th>نظري</th><th>المجموع</th><th>الحضور</th><th>النتيجة</th></tr></thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row->course->name }}</td>
                    <td>{{ $row->course->credit_hours }}</td>
                    <td>{{ $row->course->has_practical ? ($row->practical_mark ?? '—') : '' }}</td>
                    <td>{{ $row->theory_mark ?? '—' }}</td>
                    <td><strong>{{ $row->total() ?? '—' }}</strong></td>
                    <td>{{ $row->attendance_percent !== null ? $row->attendance_percent.'%' : '—' }}</td>
                    <td><span class="badge badge--{{ $row->status() }}">{{ ['passed' => 'ناجح', 'failed' => 'راسب', 'pending' => 'قيد الإصدار', 'denied' => 'محروم (حضور)'][$row->status()] }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7">لم تُنشر أي علامات بعد.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- View: portal/summary. @author abdullah --}}
<div class="tiles">
    <div class="tile"><span>المعدل</span><strong>{{ $summary['average'] ?? '—' }}</strong></div>
    <div class="tile"><span>المقررات المسجلة</span><strong>{{ $summary['courses'] }}</strong></div>
    <div class="tile"><span>المقررات المنجزة</span><strong>{{ $summary['passed'] }}</strong></div>
    <div class="tile"><span>الساعات المنجزة</span><strong>{{ $summary['hours'] }}</strong></div>
</div>

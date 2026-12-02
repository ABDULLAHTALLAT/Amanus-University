{{-- View: partials/nav-admin. @author abdullah --}}
@include('partials.nav-link', ['href' => route('admin.dashboard'), 'label' => 'نظرة عامة', 'active' => request()->routeIs('admin.dashboard')])
@php($link = fn (string $key) => ['href' => route('admin.resources.index', $key), 'active' => request()->route('resource') === $key])
@if (auth()->user()->isAdmin())
    <h2>شؤون الطلاب</h2>
    @foreach (['students' => 'الطلاب', 'enrollments' => 'العلامات والتسجيل', 'payments' => 'الرسوم والدفعات'] as $key => $label)
        @include('partials.nav-link', $link($key) + ['label' => $label])
    @endforeach
@endif
<h2>الأكاديمية</h2>
@foreach (['programs' => 'الكليات والمعاهد', 'courses' => 'المقررات', 'faculty' => 'الكادر التدريسي', 'documents' => 'الخطط والجداول'] as $key => $label)
    @include('partials.nav-link', $link($key) + ['label' => $label])
@endforeach
<h2>الموقع</h2>
@include('partials.nav-link', ['href' => route('admin.pages.index'), 'label' => 'الصفحات والمحرر المرئي', 'active' => request()->routeIs('admin.pages.*')])
@include('partials.nav-link', $link('posts') + ['label' => 'الأخبار والإعلانات'])
@include('partials.nav-link', $link('menu') + ['label' => 'قوائم الموقع'])
@include('partials.nav-link', ['href' => route('admin.media.index'), 'label' => 'مكتبة الوسائط', 'active' => request()->routeIs('admin.media.*')])
<h2>النظام</h2>
@if (auth()->user()->isAdmin())
    @include('partials.nav-link', $link('staff') + ['label' => 'المستخدمون والصلاحيات'])
    @include('partials.nav-link', ['href' => route('admin.settings.edit'), 'label' => 'إعدادات الموقع والتصميم', 'active' => request()->routeIs('admin.settings.*')])
    @include('partials.nav-link', ['href' => route('admin.activity'), 'label' => 'سجل النشاط', 'active' => request()->routeIs('admin.activity')])
@endif
@include('partials.nav-link', ['href' => route('account'), 'label' => 'حسابي والحماية', 'active' => request()->routeIs('account')])

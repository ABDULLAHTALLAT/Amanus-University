{{-- View: partials/nav-student. @author abdullah --}}
@foreach (['portal.dashboard' => 'الرئيسية', 'portal.grades' => 'علاماتي', 'portal.transcript' => 'كشف العلامات', 'portal.payments' => 'الرسوم والدفعات', 'portal.documents' => 'خطتي وجداولي', 'account' => 'حسابي والحماية'] as $name => $label)
    @include('partials.nav-link', ['href' => route($name), 'label' => $label, 'active' => request()->routeIs($name)])
@endforeach

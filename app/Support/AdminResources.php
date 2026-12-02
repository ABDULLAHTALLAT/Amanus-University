<?php

namespace App\Support;

use App\Models\Course;
use App\Models\Document;
use App\Models\Enrollment;
use App\Models\FacultyMember;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * Declarative description of each table the generic admin screens manage.
 *
 * @author abdullah
 */
final class AdminResources
{
    public static function keys(): array
    {
        return ['students', 'enrollments', 'payments', 'programs', 'courses', 'faculty', 'posts', 'documents', 'menu', 'staff'];
    }

    public static function get(string $key): array
    {
        abort_unless(in_array($key, self::keys(), true), 404);

        $config = ['key' => $key] + self::{$key}() + ['admin_only' => false, 'with' => [], 'scope' => [], 'force' => []];

        return self::withEnglishFields($config);
    }

    /**
     * Adds an optional "<field>_en" input after every translatable field of the model, so each
     * resource form gets English boxes without repeating them in every definition.
     */
    private static function withEnglishFields(array $config): array
    {
        $model = new ($config['model']);
        $translatable = method_exists($model, 'translatableAttributes') ? $model->translatableAttributes() : [];
        if ($translatable === []) {
            return $config;
        }
        $original = $config['fields'];
        $config['fields'] = function (...$args) use ($original, $translatable) {
            $result = [];
            foreach ($original(...$args) as $name => $field) {
                $result[$name] = $field;
                if (in_array($name, $translatable, true) && in_array($field['type'], ['text', 'textarea', 'richtext'], true)) {
                    $limit = $field['type'] === 'text' ? 255 : 100000;
                    $result[$name.'_en'] = ['type' => $field['type'], 'label' => $field['label'].' (English)', 'rules' => ['nullable', 'string', 'max:'.$limit]];
                }
            }

            return $result;
        };

        return $config;
    }

    private static function programOptions(): array
    {
        return Program::query()->orderBy('sort_order')->pluck('name', 'id')->all();
    }

    private static function account(?User $user): array
    {
        return [
            'name' => ['type' => 'text', 'label' => 'الاسم', 'rules' => ['required', 'string', 'max:150']],
            'email' => ['type' => 'email', 'label' => 'البريد الإلكتروني', 'rules' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)]],
            'password' => ['type' => 'password', 'label' => $user ? 'كلمة مرور جديدة (اتركها فارغة للإبقاء)' : 'كلمة مرور مؤقتة', 'rules' => [$user ? 'nullable' : 'required', \Illuminate\Validation\Rules\Password::defaults()]],
            'is_active' => ['type' => 'checkbox', 'label' => 'الحساب مفعّل', 'rules' => ['boolean'], 'default' => true],
        ];
    }

    private static function students(): array
    {
        return [
            'model' => User::class, 'title' => 'الطلاب', 'singular' => 'طالب', 'admin_only' => true,
            'scope' => ['role' => User::STUDENT], 'force' => ['role' => User::STUDENT], 'with' => ['program'],
            'search' => ['name', 'email', 'student_number'],
            'columns' => ['student_number' => 'الرقم الجامعي', 'name' => 'الاسم', 'program.name' => 'الفرع', 'study_year' => 'السنة', 'is_active' => 'مفعّل'],
            'fields' => fn (?User $u) => self::account($u) + [
                'student_number' => ['type' => 'text', 'label' => 'الرقم الجامعي', 'rules' => ['required', 'string', 'max:30', Rule::unique('users', 'student_number')->ignore($u)]],
                'program_id' => ['type' => 'select', 'label' => 'الفرع الدراسي', 'options' => self::programOptions(), 'rules' => ['required', 'exists:programs,id']],
                'study_year' => ['type' => 'number', 'label' => 'السنة الدراسية', 'rules' => ['required', 'integer', 'between:1,6']],
                'phone' => ['type' => 'text', 'label' => 'الهاتف', 'rules' => ['nullable', 'string', 'max:30']],
            ],
        ];
    }

    private static function staff(): array
    {
        return [
            'model' => User::class, 'title' => 'المستخدمون الإداريون', 'singular' => 'مستخدم', 'admin_only' => true,
            'scope' => ['role' => [User::ADMIN, User::EDITOR]],
            'search' => ['name', 'email'],
            'columns' => ['name' => 'الاسم', 'email' => 'البريد', 'role' => 'الصلاحية', 'is_active' => 'مفعّل', 'last_login_at' => 'آخر دخول'],
            'fields' => fn (?User $u) => self::account($u) + [
                'role' => ['type' => 'select', 'label' => 'الصلاحية', 'options' => [User::ADMIN => 'مدير (كل شيء)', User::EDITOR => 'محرر (المحتوى فقط)'], 'rules' => ['required', Rule::in([User::ADMIN, User::EDITOR])]],
                'reset_two_factor' => ['type' => 'checkbox', 'label' => 'إعادة ضبط التحقق بخطوتين', 'rules' => ['boolean']],
            ],
        ];
    }

    private static function enrollments(): array
    {
        return [
            'model' => Enrollment::class, 'title' => 'العلامات والتسجيل', 'singular' => 'تسجيل', 'admin_only' => true,
            'with' => ['student', 'course'], 'search' => ['student.name', 'student.student_number', 'course.name'],
            'columns' => ['student.name' => 'الطالب', 'course.name' => 'المقرر', 'academic_year' => 'العام', 'semester' => 'الفصل', 'practical_mark' => 'عملي', 'theory_mark' => 'نظري', 'is_published' => 'منشورة'],
            'fields' => fn () => [
                'user_id' => ['type' => 'select', 'label' => 'الطالب', 'rules' => ['required', Rule::exists('users', 'id')->where('role', User::STUDENT)],
                    'options' => User::query()->where('role', User::STUDENT)->orderBy('name')->get()->mapWithKeys(fn ($s) => [$s->id => $s->name.' ('.$s->student_number.')'])->all()],
                'course_id' => ['type' => 'select', 'label' => 'المقرر', 'rules' => ['required', 'exists:courses,id'],
                    'options' => Course::query()->with('program')->orderBy('program_id')->orderBy('study_year')->get()->mapWithKeys(fn ($c) => [$c->id => $c->program->name.' – '.$c->name])->all()],
                'academic_year' => ['type' => 'text', 'label' => 'العام الدراسي', 'default' => '2025-2026', 'rules' => ['required', 'regex:/^\d{4}-\d{4}$/']],
                'semester' => ['type' => 'select', 'label' => 'الفصل', 'options' => [1 => 'الأول', 2 => 'الثاني'], 'rules' => ['required', 'in:1,2']],
                'practical_mark' => ['type' => 'number', 'label' => 'العملي (من 40)', 'step' => '0.01', 'rules' => ['nullable', 'numeric', 'between:0,40']],
                'theory_mark' => ['type' => 'number', 'label' => 'النظري (من 60، أو من 100 للمقرر النظري)', 'step' => '0.01', 'rules' => ['nullable', 'numeric', 'between:0,100']],
                'attendance_percent' => ['type' => 'number', 'label' => 'نسبة الحضور %', 'rules' => ['nullable', 'integer', 'between:0,100']],
                'is_published' => ['type' => 'checkbox', 'label' => 'إظهار العلامة للطالب', 'rules' => ['boolean']],
            ],
        ];
    }

    private static function payments(): array
    {
        return [
            'model' => Payment::class, 'title' => 'الرسوم والدفعات', 'singular' => 'دفعة', 'admin_only' => true,
            'with' => ['student'], 'search' => ['title', 'student.name', 'student.student_number'],
            'columns' => ['student.name' => 'الطالب', 'title' => 'البيان', 'amount' => 'المبلغ', 'currency' => 'العملة', 'due_date' => 'الاستحقاق', 'paid_at' => 'تاريخ الدفع'],
            'fields' => fn () => [
                'user_id' => ['type' => 'select', 'label' => 'الطالب', 'rules' => ['required', Rule::exists('users', 'id')->where('role', User::STUDENT)],
                    'options' => User::query()->where('role', User::STUDENT)->orderBy('name')->pluck('name', 'id')->all()],
                'title' => ['type' => 'text', 'label' => 'البيان', 'rules' => ['required', 'string', 'max:255']],
                'amount' => ['type' => 'number', 'label' => 'المبلغ', 'step' => '0.01', 'rules' => ['required', 'numeric', 'min:0', 'max:9999999999']],
                'currency' => ['type' => 'select', 'label' => 'العملة', 'options' => ['USD' => 'USD', 'TRY' => 'TRY', 'SYP' => 'SYP'], 'rules' => ['required', 'in:USD,TRY,SYP']],
                'due_date' => ['type' => 'date', 'label' => 'تاريخ الاستحقاق', 'rules' => ['nullable', 'date']],
                'paid_at' => ['type' => 'date', 'label' => 'تاريخ الدفع (فارغ = غير مدفوعة)', 'rules' => ['nullable', 'date']],
            ],
        ];
    }

    private static function programs(): array
    {
        return [
            'model' => Program::class, 'title' => 'الكليات والمعاهد', 'singular' => 'فرع', 'search' => ['name'],
            'columns' => ['name' => 'الاسم', 'type' => 'النوع', 'years' => 'السنوات', 'sort_order' => 'الترتيب', 'is_active' => 'ظاهر'],
            'fields' => fn (?Program $p) => [
                'name' => ['type' => 'text', 'label' => 'الاسم', 'rules' => ['required', 'string', 'max:200']],
                'slug' => ['type' => 'slug', 'label' => 'الرابط المختصر', 'from' => 'name', 'rules' => ['required', 'max:190', 'regex:/^[\p{L}\p{N}-]+$/u', Rule::unique('programs', 'slug')->ignore($p)]],
                'type' => ['type' => 'select', 'label' => 'النوع', 'options' => Program::TYPES, 'rules' => ['required', Rule::in(array_keys(Program::TYPES))]],
                'years' => ['type' => 'number', 'label' => 'عدد السنوات', 'default' => 4, 'rules' => ['required', 'integer', 'between:1,6']],
                'summary' => ['type' => 'textarea', 'label' => 'نبذة مختصرة', 'rules' => ['nullable', 'string', 'max:1000']],
                'body' => ['type' => 'richtext', 'label' => 'التفاصيل', 'rules' => ['nullable', 'string', 'max:50000']],
                'image' => ['type' => 'image', 'label' => 'الصورة', 'rules' => ['nullable', 'string', 'max:500']],
                'sort_order' => ['type' => 'number', 'label' => 'الترتيب', 'default' => 0, 'rules' => ['required', 'integer', 'min:0']],
                'is_active' => ['type' => 'checkbox', 'label' => 'ظاهر في الموقع', 'default' => true, 'rules' => ['boolean']],
            ],
        ];
    }

    private static function courses(): array
    {
        return [
            'model' => Course::class, 'title' => 'المقررات', 'singular' => 'مقرر', 'with' => ['program'], 'search' => ['name', 'code', 'program.name'],
            'columns' => ['name' => 'المقرر', 'program.name' => 'الفرع', 'study_year' => 'السنة', 'semester' => 'الفصل', 'credit_hours' => 'الساعات'],
            'fields' => fn (?Course $c) => [
                'program_id' => ['type' => 'select', 'label' => 'الفرع', 'options' => self::programOptions(), 'rules' => ['required', 'exists:programs,id']],
                'name' => ['type' => 'text', 'label' => 'اسم المقرر', 'rules' => ['required', 'string', 'max:200', Rule::unique('courses', 'name')->where('program_id', request()->input('program_id'))->ignore($c)]],
                'code' => ['type' => 'text', 'label' => 'الرمز', 'rules' => ['nullable', 'string', 'max:30']],
                'study_year' => ['type' => 'number', 'label' => 'السنة', 'default' => 1, 'rules' => ['required', 'integer', 'between:1,6']],
                'semester' => ['type' => 'select', 'label' => 'الفصل', 'options' => [1 => 'الأول', 2 => 'الثاني'], 'rules' => ['required', 'in:1,2']],
                'credit_hours' => ['type' => 'number', 'label' => 'الساعات المعتمدة', 'default' => 3, 'rules' => ['required', 'integer', 'between:1,12']],
                'has_practical' => ['type' => 'checkbox', 'label' => 'له قسم عملي', 'default' => true, 'rules' => ['boolean']],
            ],
        ];
    }

    private static function faculty(): array
    {
        return [
            'model' => FacultyMember::class, 'title' => 'الكادر التدريسي', 'singular' => 'عضو', 'search' => ['name', 'qualification'],
            'columns' => ['name' => 'الاسم', 'qualification' => 'المؤهل', 'sort_order' => 'الترتيب'],
            'fields' => fn (?FacultyMember $m) => [
                'name' => ['type' => 'text', 'label' => 'الاسم', 'rules' => ['required', 'string', 'max:150', Rule::unique('faculty_members', 'name')->ignore($m)]],
                'qualification' => ['type' => 'text', 'label' => 'المؤهل العلمي', 'rules' => ['nullable', 'string', 'max:500']],
                'photo' => ['type' => 'image', 'label' => 'الصورة', 'rules' => ['nullable', 'string', 'max:500']],
                'programs' => ['type' => 'multiselect', 'label' => 'يدرّس في', 'relation' => 'programs', 'options' => self::programOptions(), 'rules' => ['nullable', 'array']],
                'sort_order' => ['type' => 'number', 'label' => 'الترتيب', 'default' => 0, 'rules' => ['required', 'integer', 'min:0']],
            ],
        ];
    }

    private static function posts(): array
    {
        return [
            'model' => Post::class, 'title' => 'الأخبار والإعلانات', 'singular' => 'منشور', 'search' => ['title', 'category'],
            'columns' => ['title' => 'العنوان', 'category' => 'التصنيف', 'published_at' => 'تاريخ النشر', 'is_published' => 'منشور'],
            'fields' => fn (?Post $p) => [
                'title' => ['type' => 'text', 'label' => 'العنوان', 'rules' => ['required', 'string', 'max:255']],
                'slug' => ['type' => 'slug', 'label' => 'الرابط المختصر', 'from' => 'title', 'rules' => ['required', 'max:190', 'regex:/^[\p{L}\p{N}-]+$/u', Rule::unique('posts', 'slug')->ignore($p)]],
                'category' => ['type' => 'text', 'label' => 'التصنيف', 'default' => 'إعلانات', 'rules' => ['required', 'string', 'max:60']],
                'excerpt' => ['type' => 'textarea', 'label' => 'المقتطف', 'rules' => ['nullable', 'string', 'max:600']],
                'body' => ['type' => 'richtext', 'label' => 'المحتوى', 'rules' => ['nullable', 'string', 'max:100000']],
                'image' => ['type' => 'image', 'label' => 'الصورة', 'rules' => ['nullable', 'string', 'max:500']],
                'published_at' => ['type' => 'date', 'label' => 'تاريخ النشر', 'default' => now()->toDateString(), 'rules' => ['required', 'date']],
                'is_published' => ['type' => 'checkbox', 'label' => 'منشور', 'default' => true, 'rules' => ['boolean']],
            ],
        ];
    }

    private static function documents(): array
    {
        return [
            'model' => Document::class, 'title' => 'الخطط والجداول والتقويم', 'singular' => 'ملف', 'with' => ['program'], 'search' => ['title', 'academic_year'],
            'columns' => ['title' => 'العنوان', 'type' => 'النوع', 'program.name' => 'الفرع', 'academic_year' => 'العام', 'file_path' => 'الملف'],
            'fields' => fn () => [
                'title' => ['type' => 'text', 'label' => 'العنوان', 'rules' => ['required', 'string', 'max:255']],
                'type' => ['type' => 'select', 'label' => 'النوع', 'options' => Document::TYPES, 'rules' => ['required', Rule::in(array_keys(Document::TYPES))]],
                'program_id' => ['type' => 'select', 'label' => 'الفرع (اختياري)', 'options' => self::programOptions(), 'rules' => ['nullable', 'exists:programs,id']],
                'academic_year' => ['type' => 'text', 'label' => 'العام الدراسي', 'rules' => ['nullable', 'regex:/^\d{4}-\d{4}$/']],
                'semester' => ['type' => 'select', 'label' => 'الفصل', 'options' => [1 => 'الأول', 2 => 'الثاني'], 'rules' => ['nullable', 'in:1,2']],
                'file_path' => ['type' => 'file', 'label' => 'ملف PDF', 'rules' => ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:10240']],
            ],
        ];
    }

    private static function menu(): array
    {
        return [
            'model' => MenuItem::class, 'title' => 'قوائم الموقع', 'singular' => 'رابط', 'search' => ['label', 'url'],
            'columns' => ['label' => 'النص', 'url' => 'الرابط', 'parent_id' => 'القائمة الأم', 'sort_order' => 'الترتيب', 'is_active' => 'ظاهر'],
            'fields' => fn (?MenuItem $m) => [
                'label' => ['type' => 'text', 'label' => 'النص', 'rules' => ['required', 'string', 'max:120']],
                'url' => ['type' => 'text', 'label' => 'الرابط', 'default' => '/', 'rules' => ['required', 'string', 'max:500', fn ($a, $v, $fail) => SafeUrl::link($v) === '' ? $fail('رابط غير مسموح.') : null]],
                'parent_id' => ['type' => 'select', 'label' => 'تحت القائمة (اختياري)', 'rules' => ['nullable', Rule::exists('menu_items', 'id')->whereNull('parent_id'), Rule::notIn([$m?->id])],
                    'options' => MenuItem::query()->whereNull('parent_id')->when($m, fn ($q) => $q->whereKeyNot($m->id))->orderBy('sort_order')->pluck('label', 'id')->all()],
                'sort_order' => ['type' => 'number', 'label' => 'الترتيب', 'default' => 0, 'rules' => ['required', 'integer', 'min:0']],
                'is_active' => ['type' => 'checkbox', 'label' => 'ظاهر', 'default' => true, 'rules' => ['boolean']],
            ],
        ];
    }
}

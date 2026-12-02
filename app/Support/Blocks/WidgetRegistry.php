<?php

namespace App\Support\Blocks;

/**
 * Definition of every builder widget and its editable fields.
 *
 * @author abdullah
 */
final class WidgetRegistry
{
    private const ALIGN = ['start' => 'يمين', 'center' => 'وسط', 'end' => 'يسار'];

    /**
     * Every widget with its fields. Each translatable field (text, textarea, richtext, lines) is
     * followed automatically by an English twin named "<field>_en", so the inspector, the
     * sanitiser and the renderer all learn about English from this one place.
     */
    public static function widgets(): array
    {
        $widgets = self::definitions();

        foreach ($widgets as $type => $widget) {
            $fields = [];
            foreach ($widget['fields'] as $name => $field) {
                $fields[$name] = $field;
                if (in_array($field[0], ['text', 'textarea', 'richtext', 'lines'], true)) {
                    $fields[$name.'_en'] = [$field[0], $field[1].' (English)', ''];
                }
            }
            $widgets[$type]['fields'] = $fields;
        }

        return $widgets;
    }

    /**
     * Props as the visitor should see them: in English, a filled "<field>_en" replaces its Arabic field.
     *
     * @param  array<string, mixed>  $props  defaults already merged in
     */
    public static function localized(array $props, string $locale): array
    {
        if ($locale !== 'en') {
            return $props;
        }
        foreach ($props as $name => $value) {
            if (str_ends_with($name, '_en') && is_string($value) && trim(strip_tags($value)) !== '') {
                $props[substr($name, 0, -3)] = $value;
            }
        }

        return $props;
    }

    private static function definitions(): array
    {
        return [
            // Landing banner: headline, two buttons, an arched photo and a floating badge.
            'hero' => ['label' => 'واجهة رئيسية', 'icon' => '◆', 'fields' => [
                'chip' => ['text', 'الشارة الصغيرة', 'جامعة الأمانوس'],
                'title' => ['text', 'العنوان', 'عنوان رئيسي'],
                'subtitle' => ['textarea', 'النص التعريفي', ''],
                'primary_label' => ['text', 'نص الزر الأول', ''],
                'primary_url' => ['url', 'رابط الزر الأول', ''],
                'secondary_label' => ['text', 'نص الزر الثاني', ''],
                'secondary_url' => ['url', 'رابط الزر الثاني', ''],
                'image' => ['image', 'الصورة', ''],
                'badge_number' => ['text', 'رقم الشارة', ''],
                'badge_label' => ['text', 'وصف الشارة', ''],
            ]],
            'heading' => ['label' => 'عنوان', 'icon' => 'H', 'fields' => [
                'text' => ['text', 'النص', 'عنوان جديد'],
                'level' => ['select', 'المستوى', 'h2', ['h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3']],
                'align' => ['select', 'المحاذاة', 'start', self::ALIGN],
                'size' => ['number', 'حجم الخط', 34, [14, 90]],
                'color' => ['color', 'اللون', ''],
            ]],
            'text' => ['label' => 'نص', 'icon' => '¶', 'fields' => [
                'html' => ['richtext', 'المحتوى', '<p>اكتب النص هنا.</p>'],
                'align' => ['select', 'المحاذاة', 'start', self::ALIGN],
                'color' => ['color', 'اللون', ''],
            ]],
            'image' => ['label' => 'صورة', 'icon' => '▣', 'fields' => [
                'src' => ['image', 'الصورة', ''],
                'alt' => ['text', 'وصف الصورة', ''],
                'link' => ['url', 'رابط عند الضغط', ''],
                'radius' => ['number', 'استدارة الحواف', 14, [0, 60]],
                'width' => ['number', 'العرض %', 100, [10, 100]],
            ]],
            'button' => ['label' => 'زر', 'icon' => '▭', 'fields' => [
                'label' => ['text', 'النص', 'اضغط هنا'],
                'url' => ['url', 'الرابط', '#'],
                'style' => ['select', 'الشكل', 'solid', ['solid' => 'ممتلئ', 'outline' => 'مفرغ', 'accent' => 'ذهبي']],
                'align' => ['select', 'المحاذاة', 'start', self::ALIGN],
            ]],
            // About block: photo, intro text and a mission / vision switcher.
            'about' => ['label' => 'نبذة وتبويبات', 'icon' => 'ℹ', 'fields' => [
                'title' => ['text', 'العنوان', 'عن الجامعة'],
                'text' => ['textarea', 'النص', ''],
                'mission' => ['textarea', 'الرسالة', ''],
                'vision' => ['textarea', 'الرؤية', ''],
                'image' => ['image', 'الصورة', ''],
                'badge_number' => ['text', 'رقم الشارة', ''],
                'badge_label' => ['text', 'وصف الشارة', ''],
                'button_label' => ['text', 'نص الزر', ''],
                'button_url' => ['url', 'رابط الزر', ''],
            ]],
            // Three columns: colleges, institutes (from the database) and a free list of services.
            'academics' => ['label' => 'الأكاديميات والخدمات', 'icon' => '🎓', 'fields' => [
                'title' => ['text', 'العنوان', 'الدراسة في الجامعة'],
                'subtitle' => ['textarea', 'نص تعريفي', ''],
                'services_title' => ['text', 'عنوان العمود الثالث', 'الخدمات الطلابية'],
                'services' => ['lines', 'سطر لكل رابط: العنوان | الرابط', "الخطط الدرسية | /plans"],
            ]],
            // Large photo tiles with a caption.
            'tiles' => ['label' => 'بطاقات صور', 'icon' => '▥', 'fields' => [
                'title' => ['text', 'العنوان', ''],
                'subtitle' => ['text', 'نص فرعي', ''],
                'items' => ['lines', 'سطر لكل بطاقة: العنوان | الوصف | رابط الصورة | الرابط', ''],
            ]],
            // Teaching staff pulled from the database.
            'faculty' => ['label' => 'الكادر التدريسي', 'icon' => '☺', 'fields' => [
                'title' => ['text', 'العنوان', 'الكادر التدريسي'],
                'count' => ['number', 'العدد', 8, [1, 24]],
            ]],
            // Call-to-action band.
            'cta' => ['label' => 'دعوة للتواصل', 'icon' => '✉', 'fields' => [
                'title' => ['text', 'العنوان', 'تواصل معنا'],
                'text' => ['textarea', 'النص', ''],
                'button_label' => ['text', 'نص الزر', ''],
                'button_url' => ['url', 'رابط الزر', ''],
                'image' => ['image', 'صورة الخلفية', ''],
            ]],
            'quick_links' => ['label' => 'روابط سريعة', 'icon' => '⇢', 'fields' => [
                'items' => ['lines', 'سطر لكل رابط: العنوان | الوصف | الرابط', "التقويم الجامعي | مواعيد العام الدراسي | /calendar"],
            ]],
            'programs' => ['label' => 'الأفرع الدراسية', 'icon' => '▦', 'fields' => [
                'title' => ['text', 'العنوان', 'الأفرع الدراسية'],
                'type' => ['select', 'النوع', 'all', ['all' => 'الكل', 'college' => 'الكليات', 'institute' => 'المعاهد']],
            ]],
            'posts' => ['label' => 'آخر المنشورات', 'icon' => '☰', 'fields' => [
                'title' => ['text', 'العنوان', 'آخر المنشورات'],
                'count' => ['number', 'العدد', 4, [1, 12]],
            ]],
            'stats' => ['label' => 'إحصائيات', 'icon' => '№', 'fields' => [
                'items' => ['lines', 'سطر لكل رقم: الرقم | الوصف', "4 | كليات"],
            ]],
            'cards' => ['label' => 'بطاقات', 'icon' => '❏', 'fields' => [
                'items' => ['lines', 'سطر لكل بطاقة: العنوان | النص | الرابط', "عنوان البطاقة | وصف قصير | #"],
            ]],
            'accordion' => ['label' => 'أسئلة قابلة للطي', 'icon' => '≡', 'fields' => [
                'items' => ['lines', 'سطر لكل عنصر: السؤال | الجواب', "السؤال | الجواب"],
            ]],
            'gallery' => ['label' => 'معرض صور', 'icon' => '▤', 'fields' => [
                'items' => ['lines', 'سطر لكل صورة: رابط الصورة | الوصف', ''],
            ]],
            'contact' => ['label' => 'معلومات التواصل', 'icon' => '✆', 'fields' => [
                'title' => ['text', 'العنوان', 'معلومات التواصل'],
            ]],
            'divider' => ['label' => 'فاصل', 'icon' => '—', 'fields' => [
                'color' => ['color', 'اللون', ''],
            ]],
            'spacer' => ['label' => 'مسافة', 'icon' => '↕', 'fields' => [
                'height' => ['number', 'الارتفاع', 40, [4, 300]],
            ]],
        ];
    }

    /**
     * Default values of one widget. Pages saved before a field existed are
     * completed with these at render time, so a new field never breaks them.
     *
     * @return array<string, mixed>
     */
    public static function defaults(string $type): array
    {
        return array_map(fn (array $field) => $field[2], self::widgets()[$type]['fields'] ?? []);
    }

    public static function sectionFields(): array
    {
        return [
            'background' => ['color', 'لون الخلفية', ''],
            'background_image' => ['image', 'صورة الخلفية', ''],
            'text_color' => ['color', 'لون النص', ''],
            'padding' => ['number', 'المسافة الرأسية', 56, [0, 200]],
            'width' => ['select', 'العرض', 'boxed', ['boxed' => 'محدود', 'full' => 'كامل']],
        ];
    }
}

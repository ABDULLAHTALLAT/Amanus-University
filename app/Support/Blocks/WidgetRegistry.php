<?php

namespace App\Support\Blocks;

/**
 * Single source of truth for the page builder. The editor inspector, the
 * server-side validator and the renderer are all driven by these definitions.
 *
 * Field format: [type, label, default, options|[min, max]]
 */
final class WidgetRegistry
{
    private const ALIGN = ['start' => 'يمين', 'center' => 'وسط', 'end' => 'يسار'];

    public static function widgets(): array
    {
        return [
            'hero' => ['label' => 'واجهة رئيسية', 'icon' => '◆', 'fields' => [
                'title' => ['text', 'العنوان', 'عنوان رئيسي'],
                'subtitle' => ['textarea', 'النص التعريفي', ''],
                'primary_label' => ['text', 'نص الزر الأول', ''],
                'primary_url' => ['url', 'رابط الزر الأول', ''],
                'secondary_label' => ['text', 'نص الزر الثاني', ''],
                'secondary_url' => ['url', 'رابط الزر الثاني', ''],
                'image' => ['image', 'صورة الخلفية', ''],
                'show_programs' => ['select', 'لوحة الأفرع الدراسية', 'yes', ['yes' => 'إظهار', 'no' => 'إخفاء']],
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

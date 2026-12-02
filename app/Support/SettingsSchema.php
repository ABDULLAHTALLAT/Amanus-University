<?php

namespace App\Support;

/**
 * Every site-wide option an administrator can change.
 *
 * @author abdullah
 */
final class SettingsSchema
{
    /**
     * Field format: [type, label, default, options]. A field named "x_en" is the English twin of "x".
     *
     * @return array<string, array{label: string, fields: array<string, array>}>
     */
    public static function groups(): array
    {
        return [
            'identity' => ['label' => 'هوية الجامعة', 'fields' => [
                'site_name' => ['text', 'اسم الجامعة', 'جامعة الأمانوس'],
                'site_name_en' => ['text', 'اسم الجامعة (English)', 'Amanus University'],
                'slogan' => ['text', 'الشعار اللفظي', 'معاً نحو التميز والنجاح'],
                'slogan_en' => ['text', 'الشعار اللفظي (English)', 'Together towards excellence and success'],
                'logo' => ['image', 'الشعار على خلفية فاتحة', '/assets/img/logo.png'],
                'logo_light' => ['image', 'الشعار على خلفية داكنة', '/assets/img/logo-light.png'],
                'footer_text' => ['text', 'نص الحقوق', 'حقوق الملكية © جامعة الأمانوس 2023'],
                'footer_text_en' => ['text', 'نص الحقوق (English)', '© 2023 Amanus University. All rights reserved.'],
            ]],
            'ticker' => ['label' => 'الشريط المتحرك تحت الهيدر', 'fields' => [
                'ticker_enabled' => ['select', 'إظهار الشريط', 'yes', ['yes' => 'نعم', 'no' => 'لا']],
                'ticker_label' => ['text', 'عنوان الشريط', 'آخر الأخبار'],
                'ticker_label_en' => ['text', 'عنوان الشريط (English)', 'Latest'],
                'ticker_items' => ['textarea', 'سطر لكل إعلان: النص | الرابط (اختياري)', ''],
                'ticker_items_en' => ['textarea', 'الإعلانات (English): text | link', ''],
                'ticker_posts' => ['select', 'إضافة آخر الأخبار تلقائياً', 'yes', ['yes' => 'نعم', 'no' => 'لا']],
            ]],
            'design' => ['label' => 'الألوان والخطوط', 'fields' => [
                // Black is the dominant colour; petrol blue and sand come straight from the crest.
                'color_ink' => ['color', 'الأسود (الغالب)', '#0b0e12'],
                'color_primary' => ['color', 'البترولي (من الشعار)', '#264264'],
                'color_petrol' => ['color', 'البترولي الفاتح', '#6f9bc0'],
                'color_accent' => ['color', 'البيج (من الشعار)', '#c4b498'],
                'color_surface' => ['color', 'لون الخلفية الفاتحة', '#f2f1ee'],
                'font_display' => ['select', 'خط العناوين', 'reem', FontCatalog::options('display')],
                'font_body' => ['select', 'خط النصوص', 'plex', FontCatalog::options('body')],
                'radius' => ['number', 'استدارة العناصر', 14, [0, 32]],
            ]],
            'contact' => ['label' => 'التواصل', 'fields' => [
                'address' => ['text', 'العنوان', 'حلب - عفرين - طريق اعزاز - محلق المدينة'],
                'address_en' => ['text', 'العنوان (English)', 'Aleppo – Afrin – Azaz Road – City Ring'],
                'phone' => ['text', 'الهاتف', '+963947879558'],
                'email' => ['text', 'البريد الإلكتروني', ''],
                'map_url' => ['url', 'رابط الخريطة', 'https://www.google.com/maps?q=36.527335,36.895872'],
                'facebook' => ['url', 'فيسبوك', 'https://www.facebook.com/AmanusUniversity/'],
                'instagram' => ['url', 'إنستغرام', 'https://www.instagram.com/amanus_university_sy'],
                'whatsapp' => ['url', 'واتساب', 'https://wa.me/963947879558'],
                'telegram' => ['url', 'تيليغرام', 'https://t.me/+JtyBqGRM7otjNWI0'],
            ]],
        ];
    }

    public static function fields(): array
    {
        return array_merge(...array_values(array_column(self::groups(), 'fields')));
    }
}

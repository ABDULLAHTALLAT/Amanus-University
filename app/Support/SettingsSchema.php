<?php

namespace App\Support;

/** Every site-wide option an administrator can change. */
final class SettingsSchema
{
    public const FONTS = ['Alexandria', 'Cairo', 'Tajawal', 'IBM Plex Sans Arabic', 'Almarai'];

    /** @return array<string, array{label: string, fields: array<string, array>}> */
    public static function groups(): array
    {
        $logo = 'https://amanusuniversity.com/wp-content/themes/AmanusUniversity/Source/images/';
        $fonts = array_combine(self::FONTS, self::FONTS);

        return [
            'identity' => ['label' => 'هوية الجامعة', 'fields' => [
                'site_name' => ['text', 'اسم الجامعة', 'جامعة الأمانوس'],
                'slogan' => ['text', 'الشعار اللفظي', 'معاً نحو التميز والنجاح'],
                'logo' => ['image', 'الشعار (خلفية فاتحة)', $logo.'New%20Logo%20-%20Dark%20-%20PNG.png'],
                'logo_light' => ['image', 'الشعار (خلفية داكنة)', $logo.'New%20Logo%20-%20Light%20-%20PNG.png'],
                'footer_text' => ['text', 'نص الحقوق', 'حقوق الملكية © جامعة الأمانوس 2023'],
                'announcement' => ['text', 'شريط إعلان أعلى الموقع (فارغ = مخفي)', ''],
                'announcement_url' => ['url', 'رابط الإعلان', ''],
            ]],
            'design' => ['label' => 'الألوان والخطوط', 'fields' => [
                'color_ink' => ['color', 'اللون الداكن', '#10302a'],
                'color_primary' => ['color', 'اللون الأساسي', '#0e6f62'],
                'color_accent' => ['color', 'لون التمييز', '#e3a92b'],
                'color_leaf' => ['color', 'اللون المساند', '#76893a'],
                'color_surface' => ['color', 'لون الخلفية', '#f3f6f2'],
                'font_display' => ['select', 'خط العناوين', 'Alexandria', $fonts],
                'font_body' => ['select', 'خط النصوص', 'IBM Plex Sans Arabic', $fonts],
                'radius' => ['number', 'استدارة العناصر', 14, [0, 32]],
            ]],
            'contact' => ['label' => 'التواصل', 'fields' => [
                'address' => ['text', 'العنوان', 'حلب - عفرين - طريق اعزاز - محلق المدينة'],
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

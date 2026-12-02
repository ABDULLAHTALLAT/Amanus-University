<?php

namespace App\Support;

/*
 * Font pairs an administrator can choose from. A "display" font is used for headings,
 * a "body" font for running text. Each entry lists a Latin face first and an Arabic face
 * second, so the browser picks the right one per character with no extra markup.
 *
 * @author abdullah
 */
final class FontCatalog
{
    /** Headings: a classical Garamond-style Latin that echoes the crest, paired with an Arabic display face. */
    public const DISPLAY = [
        'reem' => [
            'label' => 'Cormorant + ريم كوفي (الافتراضي)',
            'stack' => "'Cormorant Garamond','Reem Kufi',serif",
            'google' => ['Cormorant+Garamond:wght@600;700', 'Reem+Kufi:wght@500;600;700'],
        ],
        'messiri' => [
            'label' => 'المسيري El Messiri',
            'stack' => "'El Messiri',serif",
            'google' => ['El+Messiri:wght@500;600;700'],
        ],
        'amiri' => [
            'label' => 'Cormorant + أميري (نسخ كلاسيكي)',
            'stack' => "'Cormorant Garamond','Amiri',serif",
            'google' => ['Cormorant+Garamond:wght@600;700', 'Amiri:wght@400;700'],
        ],
    ];

    /** Running text: families that carry both Arabic and Latin glyphs. */
    public const BODY = [
        'plex' => ['label' => 'IBM Plex Sans Arabic', 'stack' => "'IBM Plex Sans Arabic',system-ui,sans-serif", 'google' => ['IBM+Plex+Sans+Arabic:wght@400;500;600']],
        'tajawal' => ['label' => 'Tajawal', 'stack' => "'Tajawal',system-ui,sans-serif", 'google' => ['Tajawal:wght@400;500;700']],
        'almarai' => ['label' => 'Almarai', 'stack' => "'Almarai',system-ui,sans-serif", 'google' => ['Almarai:wght@400;700']],
        'cairo' => ['label' => 'Cairo', 'stack' => "'Cairo',system-ui,sans-serif", 'google' => ['Cairo:wght@400;600;700']],
    ];

    /** @return array<string, string> id => label, for a select box */
    public static function options(string $role): array
    {
        return array_map(fn (array $font) => $font['label'], self::catalog($role));
    }

    /** CSS font-family list for a stored id; unknown ids fall back to the first entry. */
    public static function stack(string $role, string $id): string
    {
        $catalog = self::catalog($role);

        return ($catalog[$id] ?? reset($catalog))['stack'];
    }

    /** One Google Fonts stylesheet address that loads every face the two chosen fonts need. */
    public static function stylesheet(string $display, string $body): string
    {
        $families = array_merge(
            (self::DISPLAY[$display] ?? reset(self::DISPLAY))['google'],
            (self::BODY[$body] ?? reset(self::BODY))['google'],
        );

        return 'https://fonts.googleapis.com/css2?family='.implode('&family=', array_unique($families)).'&display=swap';
    }

    private static function catalog(string $role): array
    {
        return $role === 'display' ? self::DISPLAY : self::BODY;
    }
}

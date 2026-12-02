<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Request-scoped access to site options, with schema defaults as fallback.
 *
 * @author abdullah
 */
final class Settings
{
    private ?array $values = null;

    public function get(string $key): string
    {
        return (string) ($this->all()[$key] ?? '');
    }

    public function all(): array
    {
        if ($this->values === null) {
            // Schema defaults first, then stored values override them.
            $defaults = array_map(fn (array $field) => (string) $field[2], SettingsSchema::fields());
            $this->values = array_merge($defaults, Setting::query()->pluck('value', 'key')->map(fn ($v) => (string) $v)->all());
        }

        return $this->values;
    }

    /** Stores several options and resets the request cache. */

    public function put(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        $this->values = null;
    }

    /** Re-validates colours and fonts before they are printed inside a style tag. */
    public function themeCss(): string
    {
        $css = '';
        foreach (['ink', 'primary', 'accent', 'leaf', 'surface'] as $name) {
            $value = $this->get('color_'.$name);
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                $css .= "--$name:$value;";
            }
        }
        foreach (['display', 'body'] as $role) {
            $font = $this->get('font_'.$role);
            if (in_array($font, SettingsSchema::FONTS, true)) {
                $css .= "--font-$role:'$font';";
            }
        }
        $css .= '--radius:'.max(0, min(32, (int) $this->get('radius'))).'px;';

        return ":root{{$css}}";
    }

    public function fontUrl(): string
    {
        $families = array_unique(array_intersect([$this->get('font_display'), $this->get('font_body')], SettingsSchema::FONTS));
        $query = implode('&', array_map(fn ($f) => 'family='.str_replace(' ', '+', $f).':wght@400;500;700;800', $families));

        return 'https://fonts.googleapis.com/css2?'.($query ?: 'family=Cairo').'&display=swap';
    }
}

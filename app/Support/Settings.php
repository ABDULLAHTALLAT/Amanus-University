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

    /**
     * Text in the active language: the English twin ("key_en") when the page is English and
     * the twin is filled in, otherwise the Arabic value.
     */
    public function t(string $key): string
    {
        if (app()->getLocale() === 'en' && trim($this->get($key.'_en')) !== '') {
            return $this->get($key.'_en');
        }

        return $this->get($key);
    }

    /** Re-validates colours and font ids before they are printed inside a style tag. */
    public function themeCss(): string
    {
        $css = '';
        foreach (['ink', 'primary', 'accent', 'petrol', 'surface'] as $name) {
            $value = $this->get('color_'.$name);
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                $css .= "--$name:$value;";
            }
        }
        // Stacks come from the catalogue, never from user input.
        $css .= '--font-display:'.FontCatalog::stack('display', $this->get('font_display')).';';
        $css .= '--font-body:'.FontCatalog::stack('body', $this->get('font_body')).';';
        $css .= '--radius:'.max(0, min(32, (int) $this->get('radius'))).'px;';

        return ":root{{$css}}";
    }

    public function fontUrl(): string
    {
        return FontCatalog::stylesheet($this->get('font_display'), $this->get('font_body'));
    }
}

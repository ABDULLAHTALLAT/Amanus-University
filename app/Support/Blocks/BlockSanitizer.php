<?php

namespace App\Support\Blocks;

use App\Support\SafeUrl;
use Closure;

/**
 * Rebuilds a page tree from untrusted input, keeping only known widgets and typed values.
 *
 * @author abdullah
 */
final class BlockSanitizer
{
    // Hard limits keep a single page from growing without bound.
    private const MAX_SECTIONS = 60;
    private const MAX_COLUMNS = 4;
    private const MAX_WIDGETS_PER_COLUMN = 40;

    /** @param Closure(string): string $richText */
    public function __construct(private readonly Closure $richText) {}

    /** Entry point: returns a clean list of sections. */

    public function sanitize(mixed $sections): array
    {
        if (! is_array($sections)) {
            return [];
        }
        $widgets = WidgetRegistry::widgets();
        $clean = [];

        foreach (array_slice(array_values($sections), 0, self::MAX_SECTIONS) as $section) {
            if (! is_array($section) || ! is_array($section['columns'] ?? null)) {
                continue;
            }
            $columns = [];
            foreach (array_slice(array_values($section['columns']), 0, self::MAX_COLUMNS) as $column) {
                $items = [];
                foreach (array_slice(array_values(is_array($column) ? $column : []), 0, self::MAX_WIDGETS_PER_COLUMN) as $widget) {
                    // Unknown widget types are dropped, so only registered templates can ever render.
                    $type = is_array($widget) ? ($widget['type'] ?? null) : null;
                    if (! is_string($type) || ! isset($widgets[$type])) {
                        continue;
                    }
                    $items[] = [
                        'id' => $this->id($widget['id'] ?? null),
                        'type' => $type,
                        'props' => $this->fields($widgets[$type]['fields'], $widget['props'] ?? []),
                    ];
                }
                $columns[] = $items;
            }
            $clean[] = [
                'id' => $this->id($section['id'] ?? null),
                'settings' => $this->fields(WidgetRegistry::sectionFields(), $section['settings'] ?? []),
                'columns' => $columns ?: [[]],
            ];
        }

        return $clean;
    }

    /** Keeps only fields declared in the registry. */

    private function fields(array $definitions, mixed $input): array
    {
        $input = is_array($input) ? $input : [];
        $output = [];
        foreach ($definitions as $name => $definition) {
            [$type, , $default] = $definition;
            $value = array_key_exists($name, $input) ? $input[$name] : $default;
            $output[$name] = $this->value($type, $value, $default, $definition[3] ?? []);
        }

        return $output;
    }

    /** Coerces one value to its declared type. */

    private function value(string $type, mixed $value, mixed $default, array $options): mixed
    {
        if (! is_scalar($value) && $value !== null) {
            $value = $default;
        }
        $string = (string) ($value ?? '');

        return match ($type) {
            'number' => max($options[0], min($options[1], is_numeric($value) ? (int) $value : (int) $default)),
            'select' => array_key_exists($string, $options) ? $string : $default,
            'color' => preg_match('/^#[0-9a-fA-F]{6}$/', $string) ? strtolower($string) : '',
            'url' => SafeUrl::link($string),
            'image' => SafeUrl::image($string),
            'richtext' => ($this->richText)(mb_substr($string, 0, 50000)),
            'lines', 'textarea' => mb_substr($string, 0, 5000),
            default => mb_substr($string, 0, 300),
        };
    }

    private function id(mixed $id): string
    {
        return is_string($id) && preg_match('/^[a-z0-9]{6,20}$/', $id) ? $id : bin2hex(random_bytes(5));
    }
}

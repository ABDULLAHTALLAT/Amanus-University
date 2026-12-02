<?php

namespace App\Support\Blocks;

/**
 * Parser for the "a | b | c" text format used by list widgets.
 *
 * @author abdullah
 */
final class Lines
{
    /** @return list<list<string>> */
    public static function parse(?string $text, int $columns): array
    {
        $rows = [];
        foreach (preg_split('/\R/u', (string) $text) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, $columns));
            $rows[] = array_pad($parts, $columns, '');
        }

        return $rows;
    }
}

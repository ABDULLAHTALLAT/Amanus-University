<?php

namespace App\Support\Blocks;

/** Parses the "a | b | c" list format used by repeater widgets. */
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

<?php

namespace App\Support;

/**
 * Allow-list checks for URLs entered by editors.
 *
 * @author abdullah
 */
final class SafeUrl
{
    /** Allows relative paths, anchors, http(s), mailto and tel only. */
    public static function link(mixed $url): string
    {
        $url = self::normalise($url);
        if ($url === '') {
            return '';
        }
        if ($url[0] === '#' || self::isLocalPath($url)) {
            return $url;
        }

        return preg_match('~^(https?://|mailto:|tel:)~i', $url) ? $url : '';
    }

    /** Allows local paths and https addresses only. */

    public static function image(mixed $url): string
    {
        $url = self::normalise($url);
        if (self::isLocalPath($url)) {
            return $url;
        }

        return preg_match('~^https://~i', $url) ? $url : '';
    }

    private static function normalise(mixed $url): string
    {
        if (! is_string($url)) {
            return '';
        }
        $url = trim($url);
        // Control characters and backslashes are used to disguise schemes and hosts.
        if (strlen($url) > 1000 || preg_match('/[\x00-\x1F\x7F\\\\"\'<>]/', $url)) {
            return '';
        }

        return str_replace(' ', '%20', $url);
    }

    private static function isLocalPath(string $url): bool
    {
        return str_starts_with($url, '/') && ! str_starts_with($url, '//');
    }
}

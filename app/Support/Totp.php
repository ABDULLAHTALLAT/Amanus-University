<?php

namespace App\Support;

/**
 * Time-based one-time passwords for two-factor authentication.
 *
 * @author abdullah
 */
final class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const PERIOD = 30;

    public static function generateSecret(int $length = 32): string
    {
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= self::ALPHABET[random_int(0, 31)];
        }

        return $secret;
    }

    /** Computes the code of one time step (RFC 4226 truncation). */

    public static function code(string $secret, int $step, int $digits = 6): string
    {
        $hash = hash_hmac('sha1', pack('J', $step), self::decode($secret), true);
        // Dynamic truncation: the low 4 bits of the last byte choose where to read 4 bytes.
        $offset = ord($hash[19]) & 0x0F;
        $value = unpack('N', substr($hash, $offset, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($value % (10 ** $digits)), $digits, '0', STR_PAD_LEFT);
    }

    /**
     * Returns the matched time step, or null. Steps at or before $lastStep are
     * rejected so that a code cannot be replayed.
     */
    public static function verify(string $secret, string $input, ?int $lastStep = null, ?int $time = null): ?int
    {
        if (! preg_match('/^\d{6}$/', $input)) {
            return null;
        }
        // Accept the previous, current and next step to tolerate small clock drift.
        $current = intdiv($time ?? time(), self::PERIOD);
        for ($step = $current - 1; $step <= $current + 1; $step++) {
            if (($lastStep === null || $step > $lastStep) && hash_equals(self::code($secret, $step), $input)) {
                return $step;
            }
        }

        return null;
    }

    public static function uri(string $secret, string $account, string $issuer): string
    {
        return sprintf('otpauth://totp/%s:%s?secret=%s&issuer=%s', rawurlencode($issuer), rawurlencode($account), $secret, rawurlencode($issuer));
    }

    private static function decode(string $secret): string
    {
        $bits = '';
        foreach (str_split(strtoupper($secret)) as $char) {
            $index = strpos(self::ALPHABET, $char);
            if ($index !== false) {
                $bits .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
            }
        }
        $binary = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $binary .= chr(bindec($byte));
            }
        }

        return $binary;
    }
}

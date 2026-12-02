<?php

namespace Tests\Unit;

use App\Support\Totp;
use PHPUnit\Framework\TestCase;

/**
 * TotpTest.
 *
 * @author abdullah
 */
class TotpTest extends TestCase
{
    // Base32 of the RFC 6238 reference secret "12345678901234567890".
    private const SECRET = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

    public function test_matches_rfc_6238_vectors(): void
    {
        $this->assertSame('94287082', Totp::code(self::SECRET, intdiv(59, 30), 8));
        $this->assertSame('07081804', Totp::code(self::SECRET, intdiv(1111111109, 30), 8));
        $this->assertSame('89005924', Totp::code(self::SECRET, intdiv(1234567890, 30), 8));
        $this->assertSame('69279037', Totp::code(self::SECRET, intdiv(2000000000, 30), 8));
    }

    public function test_a_code_cannot_be_replayed(): void
    {
        $code = Totp::code(self::SECRET, 100);
        $step = Totp::verify(self::SECRET, $code, null, 3000);

        $this->assertSame(100, $step);
        $this->assertNull(Totp::verify(self::SECRET, $code, $step, 3000));
    }

    public function test_rejects_expired_and_malformed_codes(): void
    {
        $this->assertNull(Totp::verify(self::SECRET, Totp::code(self::SECRET, 100), null, 3300));
        $this->assertNull(Totp::verify(self::SECRET, 'abcdef', null, 3000));
    }
}

<?php

namespace Tests\Unit;

use App\Support\GradeCalculator;
use PHPUnit\Framework\TestCase;

/**
 * GradeCalculatorTest.
 *
 * @author abdullah
 */
class GradeCalculatorTest extends TestCase
{
    public function test_practical_and_theory_are_added(): void
    {
        $this->assertSame(75.0, GradeCalculator::total(30.0, 45.0, true));
        $this->assertSame(72.0, GradeCalculator::total(null, 72.0, false));
        $this->assertNull(GradeCalculator::total(null, 45.0, true));
    }

    public function test_pass_mark_and_attendance_rules(): void
    {
        $this->assertSame('passed', GradeCalculator::status(60.0, 70));
        $this->assertSame('failed', GradeCalculator::status(59.5, 100));
        $this->assertSame('denied', GradeCalculator::status(95.0, 69));
        $this->assertSame('pending', GradeCalculator::status(null, null));
    }

    public function test_average_is_weighted_by_credit_hours(): void
    {
        $rows = [['total' => 90.0, 'hours' => 3], ['total' => 60.0, 'hours' => 1], ['total' => null, 'hours' => 4]];

        $this->assertSame(82.5, GradeCalculator::average($rows));
        $this->assertNull(GradeCalculator::average([]));
    }
}

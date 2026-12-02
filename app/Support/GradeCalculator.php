<?php

namespace App\Support;

/**
 * Pure functions for the university grading rules.
 *
 * @author abdullah
 */
final class GradeCalculator
{
    /** Practical 40 + theory 60 = 100; a course is passed from this total. */
    public const PASS_MARK = 60;
    /** Below this attendance percentage the student is barred from the exam. */
    public const MIN_ATTENDANCE = 70;

    /** Practical plus theory mark; null until every required mark exists. */

    public static function total(?float $practical, ?float $theory, bool $hasPractical): ?float
    {
        if ($theory === null || ($hasPractical && $practical === null)) {
            return null;
        }

        return round($theory + ($hasPractical ? $practical : 0), 2);
    }

    /** @return 'denied'|'pending'|'passed'|'failed' */
    public static function status(?float $total, ?int $attendance): string
    {
        if ($attendance !== null && $attendance < self::MIN_ATTENDANCE) {
            return 'denied';
        }
        if ($total === null) {
            return 'pending';
        }

        return $total >= self::PASS_MARK ? 'passed' : 'failed';
    }

    /**
     * Credit-weighted average of the graded courses.
     *
     * @param  iterable<array{total: ?float, hours: int}>  $rows
     */
    public static function average(iterable $rows): ?float
    {
        $points = 0.0;
        $hours = 0;
        foreach ($rows as $row) {
            if ($row['total'] === null) {
                continue;
            }
            $points += $row['total'] * $row['hours'];
            $hours += $row['hours'];
        }

        return $hours > 0 ? round($points / $hours, 2) : null;
    }
}

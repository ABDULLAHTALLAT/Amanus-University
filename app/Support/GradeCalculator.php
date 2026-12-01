<?php

namespace App\Support;

/**
 * University grading rules: practical (40) + theory (60), pass mark 60,
 * minimum attendance 70%. Theory-only courses are marked out of 100.
 */
final class GradeCalculator
{
    public const PASS_MARK = 60;
    public const MIN_ATTENDANCE = 70;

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

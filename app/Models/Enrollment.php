<?php

namespace App\Models;

use App\Support\GradeCalculator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A student registered in a course for one semester, with marks and attendance.
 *
 * @author abdullah
 */
class Enrollment extends Model
{
    protected $fillable = ['user_id', 'course_id', 'academic_year', 'semester', 'practical_mark', 'theory_mark', 'attendance_percent', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'practical_mark' => 'float', 'theory_mark' => 'float'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function total(): ?float
    {
        return GradeCalculator::total($this->practical_mark, $this->theory_mark, (bool) $this->course?->has_practical);
    }

    public function status(): string
    {
        return GradeCalculator::status($this->total(), $this->attendance_percent);
    }
}

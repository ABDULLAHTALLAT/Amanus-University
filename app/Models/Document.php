<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A downloadable study plan, schedule or calendar file.
 *
 * @author abdullah
 */
class Document extends Model
{
    public const TYPES = ['plan' => 'خطة درسية', 'schedule' => 'جدول دراسي', 'calendar' => 'تقويم جامعي'];

    protected $fillable = ['type', 'title', 'program_id', 'academic_year', 'semester', 'file_path'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}

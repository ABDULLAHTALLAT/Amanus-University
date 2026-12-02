<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A subject taught in one year and semester of a programme.
 *
 * @author abdullah
 */
class Course extends Model
{
    protected $fillable = ['program_id', 'name', 'code', 'study_year', 'semester', 'credit_hours', 'has_practical'];

    protected function casts(): array
    {
        return ['has_practical' => 'boolean'];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}

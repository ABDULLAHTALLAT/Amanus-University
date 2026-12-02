<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A subject taught in one year and semester of a programme.
 *
 * @author abdullah
 */
class Course extends Model
{
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['name'];

    protected $fillable = ['program_id', 'name', 'code', 'study_year', 'semester', 'credit_hours', 'has_practical', 'name_en'];

    protected function casts(): array
    {
        return ['has_practical' => 'boolean'];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}

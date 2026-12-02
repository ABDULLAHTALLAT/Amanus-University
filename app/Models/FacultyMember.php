<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A teaching staff member who can teach in several programmes.
 *
 * @author abdullah
 */
class FacultyMember extends Model
{
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['name', 'qualification'];

    protected $fillable = ['name', 'qualification', 'photo', 'sort_order', 'name_en', 'qualification_en'];

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }
}

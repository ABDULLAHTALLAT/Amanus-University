<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A teaching staff member who can teach in several programmes.
 *
 * @author abdullah
 */
class FacultyMember extends Model
{
    protected $fillable = ['name', 'qualification', 'photo', 'sort_order'];

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }
}

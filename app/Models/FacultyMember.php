<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FacultyMember extends Model
{
    protected $fillable = ['name', 'qualification', 'photo', 'sort_order'];

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A college (4 years) or institute (2 years) with its courses, staff and documents.
 *
 * @author abdullah
 */
class Program extends Model
{
    public const TYPES = ['college' => 'كلية', 'institute' => 'معهد'];

    protected $fillable = ['name', 'slug', 'type', 'years', 'summary', 'body', 'image', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('study_year')->orderBy('semester')->orderBy('id');
    }

    public function facultyMembers(): BelongsToMany
    {
        return $this->belongsToMany(FacultyMember::class)->orderBy('sort_order');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\Translatable;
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
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['name', 'summary', 'body'];

    public const TYPES = ['college' => 'كلية', 'institute' => 'معهد'];

    protected $fillable = ['name', 'slug', 'type', 'years', 'summary', 'body', 'image', 'sort_order', 'is_active', 'name_en', 'summary_en', 'body_en'];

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

<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A page composed in the visual builder, with a draft and a published copy.
 *
 * @author abdullah
 */
class Page extends Model
{
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['title', 'meta_description'];

    protected $fillable = ['title', 'slug', 'meta_description', 'title_en', 'meta_description_en'];

    protected function casts(): array
    {
        return [
            'draft_blocks' => 'array',
            'published_blocks' => 'array',
            'is_home' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PageRevision::class)->latest('id');
    }

    public function url(): string
    {
        return $this->is_home ? url('/') : url('/p/'.$this->slug);
    }
}

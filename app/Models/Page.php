<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A page composed in the visual builder, with a draft and a published copy.
 *
 * @author abdullah
 */
class Page extends Model
{
    protected $fillable = ['title', 'slug', 'meta_description'];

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

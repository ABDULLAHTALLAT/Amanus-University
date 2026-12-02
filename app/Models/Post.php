<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

/**
 * A news item or announcement shown on the website.
 *
 * @author abdullah
 */
class Post extends Model
{
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['title', 'category', 'excerpt', 'body'];

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'is_published', 'published_at', 'title_en', 'category_en', 'excerpt_en', 'body_en'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('published_at');
    }
}

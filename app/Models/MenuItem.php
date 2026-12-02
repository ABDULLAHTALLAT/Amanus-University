<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An entry of the public navigation menu (optionally nested one level).
 *
 * @author abdullah
 */
class MenuItem extends Model
{
    use Translatable;

    /** Attributes with an English twin column. */
    protected array $translatable = ['label'];

    public $timestamps = false;

    protected $fillable = ['parent_id', 'label', 'url', 'sort_order', 'is_active', 'label_en'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->where('is_active', true)->orderBy('sort_order');
    }
}

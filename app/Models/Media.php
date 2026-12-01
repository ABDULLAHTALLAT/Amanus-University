<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['user_id', 'original_name', 'path', 'mime', 'size'];

    public function url(): string
    {
        return '/storage/'.$this->path;
    }
}

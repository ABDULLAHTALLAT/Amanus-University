<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One site option stored as a key and a value.
 *
 * @author abdullah
 */
class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];
}

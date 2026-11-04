<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoboothResult extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'created_by',
        'title',
        'image',
    ];
}

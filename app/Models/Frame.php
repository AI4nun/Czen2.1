<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'theme',
        'layout',
        'border_color',
        'slot_w',
        'slot_h',
        'pad_x',
        'pad_y',
        'gap',
        'cols',
        'rows',
        'slots',
        'canvas_w',
        'canvas_h',
        'url',
    ];
}

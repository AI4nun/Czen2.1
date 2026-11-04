<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoboothBooking extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'name',
        'email',
        'phone',
        'date',
        'time',
        'package',
        'status',
        'notes',
        'photo_strip_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

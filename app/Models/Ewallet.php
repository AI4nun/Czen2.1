<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ewallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'balance',
        'transactions',
    ];

    protected $casts = [
        'balance' => 'integer',
        'transactions' => 'array',
    ];
}

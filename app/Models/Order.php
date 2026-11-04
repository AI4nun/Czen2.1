<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'email',
        'contact',
        'phone',
        'first_name',
        'last_name',
        'address',
        'city',
        'province',
        'postal',
        'shipping_note',
        'shipping_method',
        'shipping_cost',
        'payment_method',
        'card_last',
        'billing_same',
        'vat',
        'pec',
        'status',
        'items',
        'subtotal',
        'total',
    ];

    protected $casts = [
        'items' => 'array',
        'billing_same' => 'boolean',
        'shipping_cost' => 'integer',
        'subtotal' => 'integer',
        'total' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

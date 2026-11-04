<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'img',
        'images',
        'price',
        'detail',
        'weight',
        'dimension',
        'color',
        'appearance',
        'material',
        'colors',
        'stocks',
        'solds',
        'category',
    ];

    protected $casts = [
        'images' => 'array',
        'colors' => 'array',
        'stocks' => 'array',
        'solds' => 'array',
        'price' => 'integer',
    ];

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Get primary thumbnail URL
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->images) && is_array($this->images) && count($this->images) > 0) {
            $img = $this->images[0];
        } else {
            $img = $this->img ?: '1';
        }

        $imgStr = (string)$img;
        if (str_starts_with($imgStr, 'data:') || str_starts_with($imgStr, 'http://') || str_starts_with($imgStr, 'https://')) {
            return $imgStr;
        }

        if (str_starts_with($imgStr, 'public/images/')) {
            return asset($imgStr);
        }

        if (str_starts_with($imgStr, 'images/')) {
            return asset($imgStr);
        }

        return asset('images/' . $imgStr . '.png');
    }

    /**
     * Total sold items count
     */
    public function getTotalSoldAttribute(): int
    {
        if (empty($this->solds) || !is_array($this->solds)) {
            return 0;
        }
        $total = 0;
        foreach ($this->solds as $val) {
            $total += (int)$val;
        }
        return $total;
    }

    /**
     * Total stock count across variants (null means unlimited/available)
     */
    public function getTotalStockAttribute(): ?int
    {
        $colors = !empty($this->colors) && is_array($this->colors) ? $this->colors : [''];
        $stocks = is_array($this->stocks) ? $this->stocks : [];

        $anyNull = false;
        $sum = 0;
        foreach ($colors as $color) {
            $val = $stocks[$color] ?? null;
            if ($val === null) {
                $anyNull = true;
            } else {
                $sum += (int)$val;
            }
        }

        return $anyNull ? null : $sum;
    }
}

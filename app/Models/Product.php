<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductOverview;
use App\Models\ProductSlider;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'short_des',
        'price',
        'is_discount',
        'discount_price',
        'image',
        'in_stock',
        'stock',
        'star',
        'remark',
        'category_id',
        'brand_id',
        'embedding'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function productOverview(): HasOne
    {
        return $this->hasOne(ProductOverview::class);
    }

    public function productSlider(): HasOne
    {
        return $this->hasOne(ProductSlider::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    protected $casts = [
        'embedding' => 'array', // ensures we get PHP array
    ];
}
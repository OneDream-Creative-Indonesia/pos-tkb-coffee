<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'description',
        'image_url',
        'price',
        'cost_price',
        'auto_calc_cost',
        'stock',
        'min_stock',
        'track_stock',
        'auto_deduct_ingredients',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'cost_price' => 'float',
        'auto_calc_cost' => 'boolean',
        'stock' => 'integer',
        'min_stock' => 'integer',
        'track_stock' => 'boolean',
        'auto_deduct_ingredients' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'menu_ingredients')
            ->withPivot('quantity_used')
            ->withTimestamps();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->image_url) {
            return null;
        }
        if (str_starts_with($this->image_url, 'http://') || str_starts_with($this->image_url, 'https://')) {
            return $this->image_url;
        }
        return asset(ltrim($this->image_url, '/'));
    }

    public function getMarginAttribute(): float
    {
        return (float) $this->price - (float) $this->cost_price;
    }

    public function getMarginPercentageAttribute(): float
    {
        if ((float) $this->price <= 0) {
            return 0;
        }
        return round((($this->price - $this->cost_price) / $this->price) * 100, 1);
    }

    public function calculateRecipeCost(): float
    {
        $total = 0;
        foreach ($this->ingredients as $ingredient) {
            $total += ((float) $ingredient->cost_per_unit * (float) $ingredient->pivot->quantity_used);
        }
        return round($total, 2);
    }

    public function recalculateCostIfAuto(): void
    {
        if ($this->auto_calc_cost) {
            $this->load('ingredients');
            $this->update(['cost_price' => $this->calculateRecipeCost()]);
        }
    }
}

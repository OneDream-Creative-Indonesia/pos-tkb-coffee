<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'unit',
        'stock',
        'min_stock',
        'cost_per_unit',
        'supplier',
    ];

    protected $casts = [
        'stock' => 'float',
        'min_stock' => 'float',
        'cost_per_unit' => 'float',
    ];

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_ingredients')
            ->withPivot('quantity_used')
            ->withTimestamps();
    }

    public function getInventoryValueAttribute(): float
    {
        return (float) $this->stock * (float) $this->cost_per_unit;
    }

    public function getIsLowStockAttribute(): bool
    {
        return (float) $this->stock <= (float) $this->min_stock;
    }
}

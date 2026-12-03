<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'reference_type',
        'reference_id',
        'item_name',
        'type',
        'quantity',
        'before_stock',
        'after_stock',
        'unit_cost',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'float',
        'before_stock' => 'float',
        'after_stock' => 'float',
        'unit_cost' => 'float',
    ];
}

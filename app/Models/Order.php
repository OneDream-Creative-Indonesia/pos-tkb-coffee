<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'order_type',
        'table_number',
        'payment_method',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'total_cost',
        'gross_profit',
        'paid_amount',
        'change_amount',
        'status',
        'prep_status',
        'prepared_at',
        'notes',
        'cashier_name',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount_amount' => 'float',
        'tax_amount' => 'float',
        'total_amount' => 'float',
        'total_cost' => 'float',
        'gross_profit' => 'float',
        'paid_amount' => 'float',
        'change_amount' => 'float',
        'prepared_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

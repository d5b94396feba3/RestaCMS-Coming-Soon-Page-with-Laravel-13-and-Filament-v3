<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'order_type',
        'order_time_type',
        'scheduled_time',
        'include_utensils',
        'table_number',
        'delivery_address',
        'notes',
        'total_amount',
        'status',
        'delivery_courier',
        'delivery_fee',
        'doordash_delivery_id',
        'tracking_url',
        'delivery_status',
        'payment_method',
    ];

    protected $casts = [
        'delivery_fee'     => 'decimal:2',
        'total_amount'     => 'decimal:2',
        'include_utensils' => 'boolean',
        'scheduled_time'   => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
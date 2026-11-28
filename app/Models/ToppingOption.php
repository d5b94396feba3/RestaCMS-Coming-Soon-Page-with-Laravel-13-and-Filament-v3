<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToppingOption extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];
}
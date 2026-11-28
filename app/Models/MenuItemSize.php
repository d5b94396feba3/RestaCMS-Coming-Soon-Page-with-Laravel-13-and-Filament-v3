<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItemSize extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saved(function (MenuItemSize $size) {
            if ($size->menuItem) {
                $size->menuItem->syncPricingColumns();

                // Also sync side_options table if a matching side option exists
                SideOption::where('name', $size->menuItem->name)
                    ->update(['price' => $size->price]);
            }
        });

        static::deleted(function (MenuItemSize $size) {
            if ($size->menuItem) {
                $size->menuItem->syncPricingColumns();
            }
        });
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
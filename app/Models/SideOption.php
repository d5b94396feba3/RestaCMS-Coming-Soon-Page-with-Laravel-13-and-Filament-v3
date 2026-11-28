<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SideOption extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_included_by_default' => 'boolean',
        'upcharge_price'         => 'decimal:2',
        'alacarte_price'         => 'decimal:2',
        'price'                  => 'decimal:2',
        'sort_order'             => 'integer',
    ];

    public function menuItems(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'menu_item_side_option')
                    ->withPivot(['price', 'charge_type'])
                    ->withTimestamps();
    }

    /**
     * Resolves price based on dish context, custom overrides, and global defaults.
     */
    public function resolvePrice(?MenuItem $menuItem = null, bool $isStandalone = false): float
    {
        // 1. Standalone / À La Carte Selection (No Entrée)
        if ($isStandalone || ! $menuItem) {
            return (float) ($this->alacarte_price ?? $this->price ?? 0.00);
        }

        // 2. Check for Entrée-Specific Pivot Table Override
        if ($menuItem->relationLoaded('sideOptions') || $menuItem->sideOptions()) {
            $pivotItem = $menuItem->sideOptions->firstWhere('id', $this->id);

            if ($pivotItem && isset($pivotItem->pivot)) {
                $chargeType = $pivotItem->pivot->charge_type ?? 'extra';

                if ($chargeType === 'included') {
                    return 0.00;
                }

                return (float) ($pivotItem->pivot->price ?? $this->upcharge_price ?? 0.00);
            }
        }

        // 3. Global Default Rule (When no custom dish override exists)
        if ($this->is_included_by_default) {
            return 0.00;
        }

        return (float) ($this->upcharge_price ?? 0.00);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class MenuItem extends Model
{
    protected $guarded = [];

    protected $with = ['ingredients', 'modifiers', 'sizes', 'sideOptions', 'toppingOptions'];

    protected $casts = [
        'is_available'               => 'boolean',
        'is_featured'                => 'boolean',
        'is_weekday_special'         => 'boolean',
        'is_day_exclusive'           => 'boolean',
        'has_soup_or_salad'          => 'boolean',
        'allowed_soup_salad_options' => 'array',
        'is_popular_addon'           => 'boolean',
        'max_sides'                  => 'integer',
        'meta_keywords'              => 'array',
        'special_day'                => 'array',
        'price'                      => 'decimal:2',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_menu_item')
                    ->withTimestamps();
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'ingredient_menu_item')
                    ->withPivot(['charge_type', 'price']);
    }

    public function sideOptions(): BelongsToMany
    {
        return $this->belongsToMany(SideOption::class, 'menu_item_side_option')
                    ->withPivot(['price', 'charge_type'])
                    ->withTimestamps();
    }

    public function toppingOptions(): BelongsToMany
    {
        return $this->belongsToMany(ToppingOption::class, 'menu_item_topping_option')
                    ->withPivot(['price', 'charge_type']);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(MenuItemSize::class)->orderBy('sort_order');
    }

    public function modifiers(): HasMany
    {
        return $this->hasMany(MenuItemModifier::class);
    }

    public function syncPricingColumns(): void
    {
        $sizes = $this->sizes()->orderBy('sort_order')->get();

        if ($sizes->isEmpty()) {
            return;
        }

        $sizesJson = $sizes->map(fn ($size) => [
            'name'  => $size->name,
            'price' => number_format((float) $size->price, 2, '.', ''),
        ])->values()->toArray();

        $firstPrice = (float) $sizes->first()->price;
        $lastPrice  = (float) $sizes->last()->price;

        $lunchSize  = $sizes->first(fn ($s) => stripos($s->name, 'lunch') !== false || stripos($s->name, 'cup') !== false);
        $dinnerSize = $sizes->first(fn ($s) => stripos($s->name, 'dinner') !== false || stripos($s->name, 'bowl') !== false);

        $lunchPrice  = $lunchSize ? (float) $lunchSize->price : ($this->lunch_price !== null ? $firstPrice : null);
        $dinnerPrice = $dinnerSize ? (float) $dinnerSize->price : ($this->dinner_price !== null ? $lastPrice : null);

        $basePrice = ($dinnerSize && stripos($dinnerSize->name, 'bowl') !== false)
            ? (float) $dinnerSize->price
            : $firstPrice;

        $this->updateQuietly([
            'sizes'        => json_encode($sizesJson),
            'price'        => $basePrice,
            'lunch_price'  => $lunchPrice,
            'dinner_price' => $dinnerPrice,
        ]);
    }

    public function scopeActiveSpecials($query)
    {
        if (Schema::hasColumn('menu_items', 'is_weekday_special')) {
            return $query->where('is_available', true)
                        ->where('is_weekday_special', true);
        }

        return $query->where('is_available', true);
    }

    public function getRouteKeyName(): string
    {
        return 'name';
    }
}
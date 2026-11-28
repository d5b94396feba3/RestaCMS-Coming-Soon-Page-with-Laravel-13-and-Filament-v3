<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    protected $guarded = [];

    public function menuItems(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'ingredient_menu_item')
                    ->withTimestamps();
    }
}
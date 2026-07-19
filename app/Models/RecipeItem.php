<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeItem extends Model
{
    protected $fillable = ['recipe_id', 'ingredient_id', 'qty_grams', 'cost'];

    protected $casts = [
        'qty_grams' => 'decimal:2',
        'cost' => 'decimal:2',
    ];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function calculateCost(): void
    {
        $this->loadMissing('ingredient');
        $this->cost = round($this->qty_grams * ($this->ingredient->price_per_gram ?? 0), 2);
    }
}

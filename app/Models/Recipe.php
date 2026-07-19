<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'user_id', 'name', 'category', 'selling_price', 'target_fc',
        'total_cost', 'food_cost_percent', 'proposed_price', 'margin_percent', 'notes',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'target_fc' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'food_cost_percent' => 'decimal:2',
        'proposed_price' => 'decimal:2',
        'margin_percent' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecipeItem::class);
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function calculateCost(): void
    {
        $this->loadMissing('items.ingredient');
        $total = $this->items->sum('cost');
        $this->total_cost = round($total, 2);

        // Selling Price = total_cost / (target_fc / 100)
        if ($this->target_fc > 0) {
            $this->selling_price = round($this->total_cost / ($this->target_fc / 100), 2);
            $this->proposed_price = $this->selling_price;
        } else {
            $this->selling_price = 0;
            $this->proposed_price = 0;
        }

        // Food Cost % = total_cost / selling_price
        if ($this->selling_price > 0) {
            $this->food_cost_percent = round(($this->total_cost / $this->selling_price) * 100, 2);
            $this->margin_percent = round(100 - $this->food_cost_percent, 2);
        } else {
            $this->food_cost_percent = 0;
            $this->margin_percent = 0;
        }
    }
}

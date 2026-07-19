<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model
{
    protected $fillable = [
        'user_id', 'name', 'unit', 'base_price', 'loss_percent',
        'yield_percent', 'price_after_loss', 'price_per_gram', 'notes',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'loss_percent' => 'decimal:2',
        'yield_percent' => 'decimal:2',
        'price_after_loss' => 'decimal:2',
        'price_per_gram' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function calculatePrices(): void
    {
        // Yield = 100 - loss%
        $this->yield_percent = max(0, 100 - $this->loss_percent);

        // Harga after loss = base_price / (yield% / 100)
        $this->price_after_loss = $this->yield_percent > 0
            ? round($this->base_price / ($this->yield_percent / 100), 2)
            : 0;

        // Harga per gram: dibagi 1000 jika unit kg/liter, atau 1 jika gram/ml
        $divider = in_array($this->unit, ['kg', 'liter', 'ltr']) ? 1000 : 1;
        $this->price_per_gram = $divider > 0
            ? round($this->price_after_loss / $divider, 2)
            : 0;
    }
}

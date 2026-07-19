<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'type',
        'sub_category',
        'qty',
        'low_at',
        'created_by',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'low_at' => 'decimal:2',
    ];

    protected $appends = ['is_low_stock', 'qty_display'];

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('qty', '<=', 'low_at');
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->qty <= $this->low_at;
    }

    public function getQtyDisplayAttribute(): string
    {
        $formatted = number_format((float) $this->qty, 2, ',', '.');
        return rtrim(rtrim($formatted, '0'), ',');
    }
}

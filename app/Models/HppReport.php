<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HppReport extends Model
{
    protected $fillable = ['user_id', 'year', 'month', 'total_raw_material', 'total_labor', 'total_overhead', 'total_hpp', 'total_menus_sold', 'hpp_per_menu'];
    protected $casts = ['total_raw_material' => 'decimal:2', 'total_labor' => 'decimal:2', 'total_overhead' => 'decimal:2', 'total_hpp' => 'decimal:2', 'hpp_per_menu' => 'decimal:2'];

    public function scopeOwnedBy($q, $id) { return $q->where('user_id', $id); }
    public function scopePeriod($q, $year, $month) { return $q->where('year', $year)->where('month', $month); }
}

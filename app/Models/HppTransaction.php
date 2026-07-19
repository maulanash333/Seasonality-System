<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HppTransaction extends Model
{
    protected $fillable = ['user_id', 'category_type', 'hpp_category_id', 'hpp_employee_id', 'description', 'amount', 'year', 'month', 'notes'];
    protected $casts = ['amount' => 'decimal:2'];

    public function scopeOwnedBy($q, $id) { return $q->where('user_id', $id); }
    public function scopePeriod($q, $year, $month) { return $q->where('year', $year)->where('month', $month); }
}

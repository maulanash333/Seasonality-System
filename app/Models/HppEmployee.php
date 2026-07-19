<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HppEmployee extends Model
{
    protected $fillable = ['user_id', 'name', 'position', 'salary'];
    protected $casts = ['salary' => 'decimal:2'];

    public function scopeOwnedBy($q, $id) { return $q->where('user_id', $id); }
}

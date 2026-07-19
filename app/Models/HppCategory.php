<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HppCategory extends Model
{
    protected $fillable = ['user_id', 'name', 'type'];
    public function scopeOwnedBy($q, $id) { return $q->where('user_id', $id); }
}

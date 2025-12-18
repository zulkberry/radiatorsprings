<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceOption extends Model
{
    protected $fillable = ['set_key','name','slug','sort','is_active'];

    public function scopeForSet($q, string $key) { return $q->where('set_key', $key); }
    public function scopeActive($q) { return $q->where('is_active', true); }
}

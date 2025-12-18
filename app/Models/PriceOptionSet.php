<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceOptionSet extends Model
{
    protected $table = 'price_option_sets';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key','name','description'];

    public function options() { return $this->hasMany(PriceOption::class, 'set_key', 'key'); }
}
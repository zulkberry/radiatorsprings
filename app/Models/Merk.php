<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Merk extends Model
{
    use HasFactory;

    protected $table = 'merk';

    protected $fillable = [
        'node_id',
        'name', 
        'slug'
    ];

    public function tipe()
    {
        return $this->hasMany(Tipe::class, 'id_merk');
    }

    public function priceItems()
    {
        return $this->belongsToMany(PriceItem::class, 'merk_price_items', 'id_merk', 'id_price_item');
    }

}
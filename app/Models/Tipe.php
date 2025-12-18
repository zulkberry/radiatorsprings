<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tipe extends Model
{
    use HasFactory;

    protected $table = 'tipe';

    protected $fillable = [
        'merk_id',
        'name',
        'slug'
    ];

    public function merkKendaraan()
    {
        return $this->belongsTo(Merk::class, 'id_merk');
    }
}

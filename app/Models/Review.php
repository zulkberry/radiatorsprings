<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['nama', 'profil', 'review', 'rating'];

    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}

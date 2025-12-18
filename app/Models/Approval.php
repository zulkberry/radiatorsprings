<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $table = 'approval';
    protected $fillable = [
        'node_id',
        'karyawan_id',
        'catatan',
        'status',
    ];
}

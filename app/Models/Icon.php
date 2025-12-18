<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Icon extends Model
{
    protected $table = 'icons';

    protected $fillable = [
        'node_id',
        'storage_path',
        'mime',
        'size_bytes',
        'uploaded_by',
        'name',
        'url',
        'thumb_url',
        'temp_path',
    ];

    public function node()     { return $this->belongsTo(Node::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}

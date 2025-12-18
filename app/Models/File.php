<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $table = 'files';

    protected $fillable = [
        'node_id',
        'name',
        'storage_path',
        'url',
        'temp_path',
        'mime',
        'size_bytes',
        'created_by',
        'wa_notified',
    ];

    protected $casts = [
        'wa_notified' => 'boolean',
    ];

    public function node()      { return $this->belongsTo(Node::class, 'node_id'); }
    public function uploader()  { return $this->belongsTo(Karyawan::class, 'uploaded_by'); }
}

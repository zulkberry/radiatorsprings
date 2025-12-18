<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NodeBlacklists extends Model
{
    protected $fillable = [
        'node_id',
        'is_active_custom',
        'is_active_service',
        'catatan',
    ];

    protected $casts = [
        'is_active_custom'  => 'boolean',
        'is_active_service' => 'boolean',
    ];
    
    public function node()
    {
        return $this->belongsTo(Node::class);
    }
}

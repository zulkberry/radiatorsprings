<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penamaan extends Model
{
    protected $table = 'penamaan';
    protected $fillable = ['node_id','name'];
    public function node(){ return $this->belongsTo(Node::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappGroup extends Model
{
    protected $table = 'whatsapp_groups';

    protected $fillable = [
        'name',
        'group_jid',
        'description',
        'is_active',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = [
        'title',
        'body',
        'type',
        'admin_id',
        'sent_count',
    ];
}

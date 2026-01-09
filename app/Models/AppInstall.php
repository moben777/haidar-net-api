<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppInstall extends Model
{
    use HasFactory;

    protected $table = 'app_installs';

    protected $fillable = [
        'device_id',
        'platform',
        'app_version',
        'first_install_at',
        'last_open_at',
    ];

    protected $casts = [
        'first_install_at' => 'datetime',
        'last_open_at' => 'datetime',
    ];
}
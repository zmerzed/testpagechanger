<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $fillable = [
        'active',
        'url',
        'last_file_id',
        'time_last_download',
        'email',
        'notes',
        'check_interval'
    ];

    protected $connection = 'mysql_urls'; // 👈 IMPORTANT
    protected $table = 'urls';
    
    protected $casts = [
        'active' => 'boolean',
        'time_last_download' => 'datetime',
    ];
}

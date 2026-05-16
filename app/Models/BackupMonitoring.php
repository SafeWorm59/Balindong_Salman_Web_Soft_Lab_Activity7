<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupMonitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'backup_name',
        'status',
        'size',
        'started_at',
        'finished_at',
        'message',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'size' => 'integer',
    ];
}
?>


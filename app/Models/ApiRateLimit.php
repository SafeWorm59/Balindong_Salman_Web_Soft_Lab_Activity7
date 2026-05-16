<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiRateLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'endpoint',
        'hits',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'hits' => 'integer',
    ];
}
?>


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'command',
        'status',
        'started_at',
        'finished_at',
        'output',
        'exit_code',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'exit_code' => 'integer',
    ];
}
?>
</xai:function_call name="create_file">

<xai:function_call name="edit_file">
<parameter name="path">app/Models/Book.php

<?php

// app/Models/FlowEvent.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlowEvent extends Model
{
    protected $fillable = [
        'flow_id','country','device','os','browser','is_filtered','occurred_at'
    ];
    public $timestamps = true;

    protected $casts = [
        'is_filtered' => 'boolean',
        'occurred_at' => 'datetime',
    ];

    public function flow(): BelongsTo {
        return $this->belongsTo(Flow::class);
    }
}

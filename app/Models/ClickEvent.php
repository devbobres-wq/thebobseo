<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClickEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'flow_id', 'rule_id', 'ip_hash', 'country', 'device', 'os', 'browser',
        'referrer', 'decision', 'destination_url',
    ];

    protected $casts = [
        'vpn_detected' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function flow(): BelongsTo { return $this->belongsTo(Flow::class); }
    public function rule(): BelongsTo { return $this->belongsTo(Rule::class); }
}

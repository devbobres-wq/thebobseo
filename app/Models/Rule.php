<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'flow_id','type','operator','value','effect','enabled',
    ];

    protected $casts = [
        'value'   => 'array',
        'enabled' => 'boolean',
    ];

    public function flow(): BelongsTo { return $this->belongsTo(Flow::class); }

    // scopes
    public function scopeEnabled($q)      { return $q->where('enabled', true); }
    public function scopeOfType($q,$t)    { return $q->where('type', $t); }
    public function scopeRequire($q)      { return $q->where('effect','require'); }
    public function scopeDeny($q)         { return $q->where('effect','deny'); }
}

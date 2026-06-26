<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id','plan','interval','amount','currency','method','processor','tx_hash','status','paid_at'
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'paid_at'  => 'datetime',
        'meta'     => 'array',     // NEW
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

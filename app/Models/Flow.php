<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flow extends Model
{
  protected $fillable = [
        'user_id','name','domain',
        'white_url','offer_url',
        'status','default_action',
        'max_clicks_per_ip_per_day','clicks_before_filtering',
        'purpose','integration_type','platform',
        'timezone','secret','secret_rotated_at',
        'api_key',   // ← add this
    ];

    protected $casts = [
        'status'                       => 'boolean',
        'filters'                      => 'array',
        'max_clicks_per_ip_per_day'    => 'integer',
        'clicks_before_filtering'      => 'integer',
        'secret_rotated_at'            => 'datetime',
    ];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function rules(): HasMany
    {
        // atomic rules; order not required for AND policy
        return $this->hasMany(Rule::class)->where('enabled', true);
    }

    // scopes
    public function scopeActive($q)       { return $q->where('status', true); }
    public function scopeForUser($q,$id)  { return $q->where('user_id', $id); }


      public function events(): HasMany {
        return $this->hasMany(FlowEvent::class);
    }

       /** Limit query to a user's flows */
    public function scopeOwnedBy(Builder $q, int $userId): Builder
    {
        return $q->where('user_id', $userId);
    }


      protected static function booted(): void
    {
        static::creating(function (Flow $flow) {
            if (empty($flow->api_key)) {
                // 64-char hex key
                $flow->api_key = bin2hex(random_bytes(32));
            }
        });
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscription extends Model
{
    protected $fillable = ['email', 'source', 'ip', 'user_agent', 'unsubscribed_at'];
    protected $casts = ['unsubscribed_at' => 'datetime'];
}

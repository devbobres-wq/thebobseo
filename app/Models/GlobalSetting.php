<?php

namespace App\Models;
// app/Models/GlobalSetting.php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\AsEncryptedString;

class GlobalSetting extends Model
{
    protected $fillable = [
        'company_name','address_line1','address_line2','city','country','zip',
        'contact_email','contact_phone','whatsapp_number',
        'primary_domain',
        'crypto_addresses','paypal_merchant',
        'smtp_host','smtp_port','smtp_username','smtp_password','smtp_encryption','smtp_from_email','smtp_from_name',
        'support_email','support_whatsapp','live_chat_key',
        'default_currency',
    ];

    protected $casts = [
        'crypto_addresses' => 'array',
        'smtp_password'    => 'encrypted',   // ⬅️ change to this
        'smtp_port'        => 'integer',
    ];
}

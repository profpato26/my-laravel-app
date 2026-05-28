<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppRecipient extends Model
{
    protected $fillable = [
        'campaign_id',
        'phone_number',
        'status',
        'response',
    ];

    public function campaign()
    {
        return $this->belongsTo(WhatsAppCampaign::class);
    }
}
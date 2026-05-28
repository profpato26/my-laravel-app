<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailRecipient extends Model
{
    protected $fillable = [
        'campaign_id',
        'email',
        'name',
        'status',
        'error_message',
    ];

    public function campaign()
    {
        return $this->belongsTo(EmailCampaign::class);
    }
}

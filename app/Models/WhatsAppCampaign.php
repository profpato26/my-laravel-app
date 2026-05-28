<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppCampaign extends Model
{
    protected $fillable = [
        'user_id',
        'campaign_name',
        'message',
        'total_recipients',
        'total_cost',
        'sent_count',
        'failed_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_cost' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipients()
    {
        return $this->hasMany(WhatsAppRecipient::class);
    }
}
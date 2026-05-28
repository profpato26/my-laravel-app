<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'template_name',
        'subject',
        'body',
        'template_category',
        'background_color',
        'header_color',
        'body_color',
        'button_color',
        'button_text_color',
        'font_family',
        'header_image',
        'footer_text',
        'layout',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function campaigns()
    {
        return $this->hasMany(EmailCampaign::class, 'template_id');
    }
}

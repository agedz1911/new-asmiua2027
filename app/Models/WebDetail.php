<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'web_setting_id',
        'event_title',
        'event_theme',
        'event_date',
        'event_date_description',
        'event_location',
        'event_location_description',
        'event_secretariat',
        'event_email',
        'event_phone',
        'event_whatsapp',
        'event_instagram',
        'event_mobile',
        'date_countdown',
        'whatsapp_icon',
        'instagram_icon',
        'mobile_icon',
    ];

    protected function casts(): array
    {
        return [
            'date_countdown' => 'datetime',
        ];
    }

    public function webSetting()
    {
        return $this->belongsTo(WebSetting::class);
    }
}

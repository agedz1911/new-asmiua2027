<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'site_name',
        'site_logo',
        'site_favicon',
        'site_description',
        'site_keywords',
    ];

    protected $casts = [
        'site_keywords' => 'array',
    ];

    public function webDetails()
    {
        return $this->hasMany(WebDetail::class);
    }
}

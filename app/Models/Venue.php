<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'name',
        'description',
        'url_button',
        'caption',
    ];

    public function pictures()
    {
        return $this->hasMany(PictureVenue::class, 'venue_id');
    }
}

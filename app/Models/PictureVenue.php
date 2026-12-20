<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PictureVenue extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'title',
        'caption',
        'image',
        'sort_order',
        'venue_id',
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }
}

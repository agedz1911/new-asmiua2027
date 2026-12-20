<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'color',
    ];

    public function contactDetails()
    {
        return $this->hasMany(ContactDetail::class, 'contact_id');
    }
}

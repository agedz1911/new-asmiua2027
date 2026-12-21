<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WelcomeMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'image',
        'name2',
        'title2',
        'image2',
        'name3',
        'title3',
        'image3',
        'description',
        'remark',
        'is_active',
        'no_urut'
    ];
}

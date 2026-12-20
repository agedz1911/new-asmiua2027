<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BecomeSponsor extends Model
{
     use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'sort',
        'is_active',
    ];
}

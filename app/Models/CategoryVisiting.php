<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryVisiting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'icon',
        'color',
        'description',
    ];

    public function visitings()
    {
        return $this->hasMany(Visiting::class, 'category_visiting_id');
    }
}

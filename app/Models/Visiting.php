<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visiting extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_visiting_id',
        'title',
        'description',
        'picture',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
        ];
    }

    public function categoryVisiting()
    {
        return $this->belongsTo(CategoryVisiting::class);
    }
}

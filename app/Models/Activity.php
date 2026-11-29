<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['title', 'category', 'description', 'image', 'activity_date', 'is_featured', 'is_published'];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}

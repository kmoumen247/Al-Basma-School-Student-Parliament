<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParliamentMember extends Model
{
    protected $fillable = ['name', 'grade', 'position', 'image', 'is_featured'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }
}

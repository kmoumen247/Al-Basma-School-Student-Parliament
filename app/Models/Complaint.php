<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = ['name', 'grade', 'type', 'details', 'is_anonymous', 'status'];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'tag', 'description', 'url', 'image', 'position', 'visible'];

    protected $attributes = ['tag' => '', 'description' => '', 'visible' => true];

    protected function casts(): array
    {
        return ['visible' => 'boolean', 'position' => 'integer'];
    }
}

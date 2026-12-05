<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
    'title', 'slug', 'category', 'description',
    'thumbnail', 'gallery', 'tech_stack',
    'demo_url', 'repo_url', 'is_featured',
    ];

    protected $casts = [
        'gallery'     => 'array',
        'tech_stack'  => 'array',
        'is_featured' => 'boolean',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'avatar',
        'cv_file',
        'headline',
        'bio',
        'location',
        'years_experience',
        'email',
        'github_url',
        'linkedin_url',
    ];
}
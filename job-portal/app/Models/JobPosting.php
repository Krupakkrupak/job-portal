<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruiter_profile_id',
        'title',
        'description',
        'location',
        'required_skills',
        'is_active',
    ];

    public function recruiterProfile()
    {
        return $this->belongsTo(RecruiterProfile::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

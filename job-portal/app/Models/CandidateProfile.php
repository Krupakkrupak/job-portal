<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'resume_path',
        'github_username',
        'linkedin_url',
        'self_intro_text',
        'communication_score',
        'overall_skill_score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function skills()
    {
        return $this->hasMany(CandidateSkill::class);
    }

    public function githubStats()
    {
        return $this->hasOne(GithubStat::class);
    }
}

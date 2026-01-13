<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GithubStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_profile_id',
        'public_repos',
        'total_commits',
        'technical_score',
        'languages',
        'last_fetched_at',
    ];

    protected $casts = [
        'languages' => 'array',
        'last_fetched_at' => 'datetime',
    ];

    public function candidateProfile()
    {
        return $this->belongsTo(CandidateProfile::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_posting_id',
        'candidate_profile_id',
        'status',
        'technical_score',
        'communication_score',
        'total_score',
    ];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function candidateProfile()
    {
        return $this->belongsTo(CandidateProfile::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    protected static function booted()
    {
        static::created(function (Application $application) {
            $application->updateStatusByScores();
        });

        static::updated(function (Application $application) {
            if ($application->wasChanged(['total_score', 'communication_score'])) {
                $application->updateStatusByScores();
            }
        });
    }

    public function updateStatusByScores(): void
    {
        $total = $this->total_score;
        $comm = $this->communication_score;
        $oldStatus = $this->status;

        if ($total < 60) {
            $this->status = 'Applied';
        } elseif ($total < 75) {
            $this->status = 'Shortlisted';
        } elseif ($total < 85) {
            $this->status = 'Technical Checked';
        } elseif ($comm >= 70) {
            $this->status = 'HR Checked';
        } else {
            $this->status = 'Technical Checked';
        }

        $this->save();

        // Send notification if status changed
        if ($oldStatus !== $this->status) {
            $this->candidateProfile->user->notifications()->create([
                'title' => 'Application Status Updated',
                'message' => "Your application for {$this->jobPosting->title} has moved to: {$this->status}",
            ]);
        }
    }
}

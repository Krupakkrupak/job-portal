<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobPosting::query()
            ->where('is_active', true)
            ->latest()
            ->with(['recruiterProfile.user'])
            ->get();

        return view('jobs.index', [
            'jobs' => $jobs,
        ]);
    }

    public function apply(Request $request, JobPosting $jobPosting)
    {
        $candidateProfile = $request->user()->candidateProfile;

        $alreadyApplied = Application::query()
            ->where('job_posting_id', $jobPosting->id)
            ->where('candidate_profile_id', $candidateProfile->id)
            ->exists();

        if (!$alreadyApplied) {
            $app = Application::create([
                'job_posting_id' => $jobPosting->id,
                'candidate_profile_id' => $candidateProfile->id,
                'status' => 'Applied',
                'technical_score' => $candidateProfile->githubStats?->technical_score ?? 0,
                'communication_score' => $candidateProfile->communication_score ?? 0,
                'total_score' => $candidateProfile->overall_skill_score ?? 0,
            ]);
            $app->updateStatusByScores();
        }

        return redirect()->route('candidate.applications.index');
    }
}

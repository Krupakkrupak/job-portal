<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        $jobs = JobPosting::query()
            ->where('recruiter_profile_id', $recruiterProfile->id)
            ->latest()
            ->get();

        return view('recruiter.jobs.index', [
            'jobs' => $jobs,
        ]);
    }

    public function create()
    {
        return view('recruiter.jobs.create');
    }

    public function store(Request $request)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'required_skills' => ['nullable', 'string'],
        ]);

        JobPosting::create([
            'recruiter_profile_id' => $recruiterProfile->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?? null,
            'required_skills' => $validated['required_skills'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('recruiter.jobs.index');
    }

    public function applicants(Request $request, JobPosting $jobPosting)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        if ($jobPosting->recruiter_profile_id !== $recruiterProfile->id) {
            abort(403);
        }

        $applications = $jobPosting->applications()
            ->with(['candidateProfile.user'])
            ->latest()
            ->get();

        return view('recruiter.jobs.applicants', [
            'job' => $jobPosting,
            'applications' => $applications,
        ]);
    }
}

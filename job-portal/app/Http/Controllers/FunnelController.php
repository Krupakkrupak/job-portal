<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class FunnelController extends Controller
{
    public function index(Request $request)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        $applications = Application::query()
            ->whereHas('jobPosting', fn($q) => $q->where('recruiter_profile_id', $recruiterProfile->id))
            ->with(['candidateProfile.user', 'jobPosting'])
            ->latest()
            ->get();

        $stages = [
            'Applied',
            'Shortlisted',
            'Technical Checked',
            'HR Checked',
            'Selected',
        ];

        return view('recruiter.funnel', [
            'applications' => $applications,
            'stages' => $stages,
        ]);
    }

    public function updateStage(Request $request, Application $application)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        if ($application->jobPosting->recruiter_profile_id !== $recruiterProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Applied,Shortlisted,Technical Checked,HR Checked,Selected,Rejected'],
        ]);

        $oldStatus = $application->status;
        $application->status = $validated['status'];
        $application->save();

        // Send notification if status changed
        if ($oldStatus !== $application->status) {
            $application->candidateProfile->user->notifications()->create([
                'title' => 'Application Status Updated',
                'message' => "Your application for {$application->jobPosting->title} has moved to: {$application->status}",
            ]);
        }

        return back()->with('success', 'Application stage updated.');
    }
}

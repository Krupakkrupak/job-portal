<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use App\Models\Notification;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request, Application $application)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        if ($application->jobPosting->recruiter_profile_id !== $recruiterProfile->id) {
            abort(403);
        }

        $reviews = $application->reviews()->with('reviewer')->latest()->get();

        return view('recruiter.reviews.index', [
            'application' => $application,
            'reviews' => $reviews,
        ]);
    }

    public function create(Request $request, Application $application)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        if ($application->jobPosting->recruiter_profile_id !== $recruiterProfile->id) {
            abort(403);
        }

        return view('recruiter.reviews.create', [
            'application' => $application,
        ]);
    }

    public function store(Request $request, Application $application)
    {
        $recruiterProfile = $request->user()->recruiterProfile;

        if ($application->jobPosting->recruiter_profile_id !== $recruiterProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:tech,hr'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'comments' => ['nullable', 'string'],
        ]);

        Review::create([
            'application_id' => $application->id,
            'reviewer_id' => $request->user()->id,
            'type' => $validated['type'],
            'score' => $validated['score'],
            'comments' => $validated['comments'],
        ]);

        // Send notification to candidate about new review
        $candidate = $application->candidateProfile->user;
        $reviewType = ucfirst($validated['type']);
        
        Notification::create([
            'user_id' => $candidate->id,
            'title' => 'New Review Received',
            'message' => "You received a {$reviewType} review for your application to {$application->jobPosting->title}. Score: {$validated['score']}/100",
        ]);

        return redirect()->route('recruiter.reviews.index', $application)->with('success', 'Review added and candidate notified.');
    }
}

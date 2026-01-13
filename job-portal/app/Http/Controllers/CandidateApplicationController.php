<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CandidateApplicationController extends Controller
{
    public function index(Request $request)
    {
        $candidateProfile = $request->user()->candidateProfile;

        $applications = $candidateProfile->applications()
            ->with(['jobPosting.recruiterProfile.user'])
            ->latest()
            ->get();

        return view('candidate.applications.index', [
            'applications' => $applications,
        ]);
    }
}

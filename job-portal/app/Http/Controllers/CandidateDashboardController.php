<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CandidateDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $profile = $user->candidateProfile;
        $skills = $profile
            ? $profile->skills()->with('skill')->orderByDesc('score')->get()
            : collect();
        $github = $profile ? $profile->githubStats : null;

        return view('candidate.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'skills' => $skills,
            'githubStats' => $github,
        ]);
    }
}

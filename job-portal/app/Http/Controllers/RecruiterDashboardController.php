<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecruiterDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('recruiter.dashboard', [
            'user' => $user,
            'profile' => $user->recruiterProfile,
        ]);
    }
}

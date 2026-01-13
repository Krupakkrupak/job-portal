<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        return redirect()->route($user->role === 'recruiter' ? 'recruiter.dashboard' : 'candidate.dashboard');
    }
}

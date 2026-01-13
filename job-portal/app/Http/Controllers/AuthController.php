<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use App\Models\RecruiterProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['candidate', 'recruiter'])],
            'company_name' => [Rule::requiredIf(fn () => $request->input('role') === 'recruiter'), 'nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        if ($user->role === 'candidate') {
            CandidateProfile::create(['user_id' => $user->id]);
        }

        if ($user->role === 'recruiter') {
            RecruiterProfile::create([
                'user_id' => $user->id,
                'company_name' => $validated['company_name'] ?? 'Company',
            ]);
        }

        Auth::login($user);

        return redirect()->route($user->role === 'recruiter' ? 'recruiter.dashboard' : 'candidate.dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, (bool) $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();

        return redirect()->route($user->role === 'recruiter' ? 'recruiter.dashboard' : 'candidate.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

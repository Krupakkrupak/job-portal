<?php

namespace App\Http\Controllers;

use App\Services\SkillMapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('candidate.profile', [
            'user' => $user,
            'profile' => $user->candidateProfile,
        ]);
    }

    public function update(Request $request, SkillMapService $skillMapService)
    {
        $candidateProfile = $request->user()->candidateProfile;

        $validated = $request->validate([
            'github_username' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'self_intro_text' => ['nullable', 'string'],
            'resume' => ['nullable', 'file', 'mimes:pdf,txt', 'max:5120'],
        ]);

        $resumeExt = null;
        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $candidateProfile->resume_path = $path;
            $resumeExt = strtolower($request->file('resume')->getClientOriginalExtension());
        }

        $candidateProfile->github_username = $validated['github_username'] ?? null;
        $candidateProfile->linkedin_url = $validated['linkedin_url'] ?? null;
        $candidateProfile->self_intro_text = $validated['self_intro_text'] ?? null;
        $candidateProfile->save();

        $skillMapService->refreshForCandidateProfile($candidateProfile->id);

        $skillsCount = $candidateProfile->skills()->count();

        $warning = null;
        if ($resumeExt === 'pdf' && !class_exists(\Smalot\PdfParser\Parser::class)) {
            $warning = 'PDF uploaded, but PDF text extraction is not enabled. Install smalot/pdfparser or upload a TXT resume.';
        }

        if ($skillsCount === 0) {
            return redirect()->route('candidate.dashboard')->with('warning', $warning ?? 'No skills were extracted. Upload a TXT resume or add a GitHub username and refresh.');
        }

        if ($warning) {
            return redirect()->route('candidate.dashboard')->with('warning', $warning);
        }

        return redirect()->route('candidate.dashboard')->with('success', 'Skill map updated successfully.');
    }

    public function refreshSkills(Request $request, SkillMapService $skillMapService)
    {
        $candidate = $request->user()->candidateProfile;

        $skillMapService->refreshForCandidateProfile($candidate->id);

        // Update all applications for this candidate with new scores and recompute stage
        foreach ($candidate->applications as $app) {
            $app->technical_score = $candidate->githubStats?->technical_score ?? 0;
            $app->communication_score = $candidate->communication_score ?? 0;
            $app->total_score = $candidate->overall_skill_score ?? 0;
            $app->save(); // triggers observer to recompute stage
        }

        return redirect()->route('candidate.dashboard')->with('success', 'Skills refreshed and funnel stages updated.');
    }
}

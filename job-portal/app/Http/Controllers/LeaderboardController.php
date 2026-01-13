<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use App\Models\CandidateSkill;
use App\Models\Skill;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $skillFilter = $request->get('skill');

        $query = CandidateProfile::with(['user', 'githubStats'])
            ->whereNotNull('overall_skill_score')
            ->orderByDesc('overall_skill_score');

        if ($skillFilter) {
            $skill = Skill::where('name', $skillFilter)->first();
            if ($skill) {
                $candidateIds = CandidateSkill::where('skill_id', $skill->id)
                    ->pluck('candidate_profile_id');
                $query->whereIn('id', $candidateIds);
            }
        }

        $candidates = $query->paginate(20);

        $skills = Skill::orderBy('name')->pluck('name');

        return view('leaderboard', [
            'candidates' => $candidates,
            'skills' => $skills,
            'skillFilter' => $skillFilter,
        ]);
    }
}

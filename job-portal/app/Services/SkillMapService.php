<?php

namespace App\Services;

use App\Models\CandidateSkill;
use App\Models\GithubStat;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;

class SkillMapService
{
    public function __construct(
        private readonly ResumeSkillExtractor $resumeSkillExtractor,
        private readonly GithubService $githubService,
    ) {
    }

    public function refreshForCandidateProfile(int $candidateProfileId): void
    {
        $candidate = \App\Models\CandidateProfile::query()->findOrFail($candidateProfileId);

        DB::transaction(function () use ($candidate) {
            $resumeSkills = [];

            if ($candidate->resume_path) {
                $resumeSkills = $this->resumeSkillExtractor->extractSkills('public', $candidate->resume_path);
            }

            $github = [
                'public_repos' => 0,
                'active_repos' => 0,
                'total_commits' => 0,
                'languages' => [],
            ];

            if ($candidate->github_username) {
                $github = $this->githubService->fetchSummary($candidate->github_username);
            }

            $githubLanguages = array_keys($github['languages'] ?? []);

            $allSkillNames = array_values(array_unique(array_merge($resumeSkills, $githubLanguages)));

            foreach ($allSkillNames as $name) {
                $skill = Skill::query()->firstOrCreate(['name' => $name]);

                $inResume = in_array($name, $resumeSkills, true);
                $inGithub = in_array($name, $githubLanguages, true);

                $score = 0;
                if ($inResume && $inGithub) {
                    $score = 85;
                } elseif ($inGithub) {
                    $score = 70;
                } elseif ($inResume) {
                    $score = 50;
                }

                CandidateSkill::query()->updateOrCreate(
                    [
                        'candidate_profile_id' => $candidate->id,
                        'skill_id' => $skill->id,
                    ],
                    [
                        'score' => $score,
                    ]
                );
            }

            $githubScore = $this->computeGithubScore(
                (int) ($github['public_repos'] ?? 0),
                (int) ($github['active_repos'] ?? 0),
                (int) ($github['total_commits'] ?? 0),
                count($githubLanguages),
            );

            $resumeScore = min(count($resumeSkills) * 10, 100);
            
            // Calculate ATS score based on resume quality
            $atsScore = $this->calculateATSScore($candidate);
            
            // Communication score is weighted average of ATS score and resume quality
            $communicationScore = round((0.6 * $atsScore) + (0.4 * $resumeScore), 2);
            
            $overall = round((0.6 * $githubScore) + (0.4 * $resumeScore), 2);

            $candidate->overall_skill_score = $overall;
            $candidate->communication_score = $communicationScore;
            $candidate->save();

            GithubStat::query()->updateOrCreate(
                ['candidate_profile_id' => $candidate->id],
                [
                    'public_repos' => (int) ($github['public_repos'] ?? 0),
                    'total_commits' => (int) ($github['total_commits'] ?? 0),
                    'technical_score' => $githubScore,
                    'languages' => $github['languages'] ?? [],
                    'last_fetched_at' => now(),
                ]
            );
        });
    }

    private function calculateATSScore($candidate): float
    {
        $score = 0;
        
        // Check for resume presence (40 points)
        if ($candidate->resume_path) {
            $score += 40;
        }
        
        // Check for self introduction (20 points)
        if (!empty($candidate->self_intro_text)) {
            $introLength = strlen($candidate->self_intro_text);
            if ($introLength >= 100) {
                $score += 20; // Good introduction
            } elseif ($introLength >= 50) {
                $score += 10; // Decent introduction
            }
        }
        
        // Check for LinkedIn profile (20 points)
        if (!empty($candidate->linkedin_url)) {
            $score += 20;
        }
        
        // Check for GitHub profile (20 points)
        if (!empty($candidate->github_username)) {
            $score += 20;
        }
        
        // Bonus for having all sections complete (10 points)
        if ($candidate->resume_path && !empty($candidate->self_intro_text) && !empty($candidate->linkedin_url) && !empty($candidate->github_username)) {
            $score = min($score + 10, 100);
        }
        
        return min($score, 100);
    }

    private function computeGithubScore(int $publicRepos, int $activeRepos, int $totalCommits, int $languageCount): float
    {
        $repoScore = min($publicRepos * 5, 40);
        $activityScore = min($activeRepos * 10, 30);
        $commitScore = min($totalCommits * 0.05, 30);
        $languageScore = min($languageCount * 5, 30);

        return $repoScore + $activityScore + $commitScore + $languageScore;
    }
}

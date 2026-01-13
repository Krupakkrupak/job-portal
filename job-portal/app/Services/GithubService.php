<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;

class GithubService
{
    public function fetchSummary(string $username): array
    {
        $username = trim($username);
        if ($username === '') {
            return [
                'public_repos' => 0,
                'active_repos' => 0,
                'total_commits' => 0,
                'languages' => [],
            ];
        }

        $repos = $this->fetchRepos($username);
        $totalCommits = $this->fetchRecentCommitCount($username);

        $now = now();
        $activeCutoff = $now->copy()->subDays(180);

        $languages = [];
        $activeRepos = 0;

        foreach ($repos as $repo) {
            $lang = $repo['language'] ?? null;
            if ($lang) {
                $languages[$lang] = ($languages[$lang] ?? 0) + 1;
            }

            $pushedAt = $repo['pushed_at'] ?? null;
            if ($pushedAt) {
                try {
                    $pushed = Carbon::parse($pushedAt);
                    if ($pushed->greaterThanOrEqualTo($activeCutoff)) {
                        $activeRepos++;
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        return [
            'public_repos' => count($repos),
            'active_repos' => $activeRepos,
            'total_commits' => $totalCommits,
            'languages' => $languages,
        ];
    }

    private function fetchRepos(string $username): array
    {
        $all = [];
        $page = 1;

        while (true) {
            $response = Http::withHeaders([
                'Accept' => 'application/vnd.github+json',
                'User-Agent' => config('app.name', 'JobPortal'),
            ])->get("https://api.github.com/users/{$username}/repos", [
                'per_page' => 100,
                'page' => $page,
                'sort' => 'pushed',
            ]);

            if (!$response->successful()) {
                return [];
            }

            $data = $response->json();
            if (!is_array($data) || count($data) === 0) {
                break;
            }

            $all = array_merge($all, $data);

            if (count($data) < 100) {
                break;
            }

            $page++;
            if ($page > 3) {
                break;
            }
        }

        return $all;
    }

    private function fetchRecentCommitCount(string $username): int
    {
        $total = 0;
        $page = 1;

        while (true) {
            $response = Http::withHeaders([
                'Accept' => 'application/vnd.github+json',
                'User-Agent' => config('app.name', 'JobPortal'),
            ])->get("https://api.github.com/users/{$username}/events/public", [
                'per_page' => 100,
                'page' => $page,
            ]);

            if (!$response->successful()) {
                return 0;
            }

            $events = $response->json();
            if (!is_array($events) || count($events) === 0) {
                break;
            }

            foreach ($events as $event) {
                if (($event['type'] ?? null) !== 'PushEvent') {
                    continue;
                }

                $commits = $event['payload']['commits'] ?? [];
                if (is_array($commits)) {
                    $total += count($commits);
                }
            }

            if (count($events) < 100) {
                break;
            }

            $page++;
            if ($page > 3) {
                break;
            }
        }

        return $total;
    }
}

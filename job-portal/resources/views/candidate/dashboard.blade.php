@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-briefcase text-blue-600 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-600">Overall Score</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $profile->overall_skill_score ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-code text-green-600 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-600">Technical Score</p>
                        <p class="text-2xl font-bold text-green-600">{{ $githubStats?->technical_score ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-comments text-purple-600 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-600">Communication</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $profile->communication_score ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-github text-gray-800"></i> GitHub Summary
            </h2>
            @if($githubStats)
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Public Repos</span>
                        <span class="font-semibold">{{ $githubStats->public_repos }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Total Commits</span>
                        <span class="font-semibold">{{ $githubStats->total_commits ?? 0 }}</span>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-gray-600 mb-2">Languages</p>
                        <div class="flex flex-wrap gap-2">
                            @if($githubStats->languages)
                                @php
                                    $languages = is_string($githubStats->languages) ? json_decode($githubStats->languages, true) : $githubStats->languages;
                                    arsort($languages);
                                    $topLanguages = array_slice($languages, 0, 5, true);
                                @endphp
                                @foreach($topLanguages as $lang => $count)
                                    @php
                                        $skillConfig = config("skills." . strtolower($lang));
                                        $icon = $skillConfig['icon'] ?? 'fas fa-code';
                                        $color = $skillConfig['color'] ?? 'text-gray-600';
                                        $displayName = $skillConfig['name'] ?? $lang;
                                    @endphp
                                    <span class="px-3 py-1 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full text-sm flex items-center gap-2">
                                        <i class="{{ $icon }} {{ $color }}"></i>
                                        <span class="font-medium">{{ $displayName }}</span>
                                        <span class="text-xs text-gray-600">{{ $count }}</span>
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <p class="text-gray-500">No GitHub data. Add your username in profile.</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-tools text-gray-800"></i> Skills
            </h2>
            @if($skills->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($skills as $skill)
                        @php
                            $skillConfig = config("skills." . strtolower($skill->skill->name));
                            $icon = $skillConfig['icon'] ?? 'fas fa-star';
                            $color = $skillConfig['color'] ?? 'text-gray-600';
                            $displayName = $skillConfig['name'] ?? $skill->skill->name;
                        @endphp
                        <span class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full text-sm flex items-center gap-2">
                            <i class="{{ $icon }} text-xs"></i>
                            {{ $displayName }}
                        </span>
                    @endforeach
                </div>
                @if($skills->isNotEmpty() && $skills->first()->relationLoaded('skill') && $skills->first()->skill)
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Top Skills by Score</p>
                        <div class="space-y-1">
                            @foreach($skills->take(5) as $s)
                                @php
                                    $skillConfig = config("skills." . strtolower($s->skill->name));
                                    $icon = $skillConfig['icon'] ?? 'fas fa-star';
                                    $color = $skillConfig['color'] ?? 'text-gray-600';
                                    $displayName = $skillConfig['name'] ?? $s->skill->name;
                                @endphp
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2">
                                        <i class="{{ $icon }} {{ $color }}"></i>
                                        <span class="text-sm">{{ $displayName }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-20 bg-gray-200 rounded-full h-2">
                                            <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: {{ min(100, $s->score) }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-700">{{ $s->score }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <p class="text-gray-500">No skills extracted. Upload resume or add GitHub username.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('candidate.profile.edit') }}" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 transition">
                <i class="fas fa-edit"></i> Update Profile
            </a>
            <form method="POST" action="{{ route('candidate.profile.refresh_skills') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
                    <i class="fas fa-sync"></i> Refresh Skills
                </button>
            </form>
            <a href="{{ route('jobs.index') }}" class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition">
                <i class="fas fa-search"></i> Browse Jobs
            </a>
            <a href="{{ route('candidate.applications.index') }}" class="px-4 py-2 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-lg hover:from-orange-700 hover:to-red-700 transition">
                <i class="fas fa-file-alt"></i> My Applications
            </a>
        </div>
    </div>
</div>
@endsection

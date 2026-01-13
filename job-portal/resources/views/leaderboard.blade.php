@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Skill Leaderboard</h1>
        <p class="text-gray-600">Top candidates ranked by overall skill score</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('leaderboard.index') }}" class="flex items-center gap-4">
            <label for="skill" class="text-gray-700 font-medium">Filter by skill</label>
            <select name="skill" id="skill" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" onchange="this.form.submit()">
                <option value="">All Skills</option>
                @foreach($skills as $skill)
                    <option value="{{ $skill }}" {{ $skillFilter === $skill ? 'selected' : '' }}>{{ $skill }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($candidates->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">No candidates found.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Rank</th>
                            <th class="px-6 py-4 text-left font-semibold">Name</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-center font-semibold">Overall Score</th>
                            <th class="px-6 py-4 text-center font-semibold">Technical Score</th>
                            <th class="px-6 py-4 text-center font-semibold">Communication</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($candidates as $i => $candidate)
                            <tr class="{{ $i % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-purple-50 transition">
                                <td class="px-6 py-4">
                                    @if($i === 0)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-400 text-white rounded-full font-bold">1</span>
                                    @elseif($i === 1)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-400 text-white rounded-full font-bold">2</span>
                                    @elseif($i === 2)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-orange-400 text-white rounded-full font-bold">3</span>
                                    @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 rounded-full font-bold">{{ $candidates->firstItem() + $i }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $candidate->user->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $candidate->user->email }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full font-semibold">{{ $candidate->overall_skill_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full font-semibold">{{ $candidate->githubStats?->technical_score ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full font-semibold">{{ $candidate->communication_score ?? 0 }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $candidates->links() }}
        </div>
    @endif
</div>
@endsection

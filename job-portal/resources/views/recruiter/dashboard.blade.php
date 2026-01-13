@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-600">Company</p>
                        <p class="font-semibold">{{ $profile?->company_name ?? 'Not set' }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-user-tie text-purple-600 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-600">Designation</p>
                        <p class="font-semibold">{{ $profile?->designation ?? 'Not set' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <a href="{{ route('recruiter.jobs.create') }}" class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
                <i class="fas fa-plus-circle"></i>
                <span>Post a New Job</span>
            </a>
            <a href="{{ route('recruiter.jobs.index') }}" class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 transition">
                <i class="fas fa-list"></i>
                <span>My Job Posts</span>
            </a>
            <a href="{{ route('recruiter.funnel.index') }}" class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition">
                <i class="fas fa-filter"></i>
                <span>Hiring Funnel</span>
            </a>
            <a href="{{ route('leaderboard.index') }}" class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-lg hover:from-orange-700 hover:to-red-700 transition">
                <i class="fas fa-trophy"></i>
                <span>Skill Leaderboard</span>
            </a>
        </div>
    </div>
</div>
@endsection

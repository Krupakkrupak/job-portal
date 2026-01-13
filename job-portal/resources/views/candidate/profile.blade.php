@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-100 to-pink-100 py-12 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Update Profile</h1>
            <p class="text-gray-600">Add your details and skills</p>
        </div>

        <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="github_username" class="block text-gray-700 font-medium mb-2">
                        <i class="fab fa-github mr-2"></i>GitHub Username
                    </label>
                    <input type="text" id="github_username" name="github_username" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" value="{{ old('github_username', $profile?->github_username) }}">
                </div>

                <div>
                    <label for="linkedin_url" class="block text-gray-700 font-medium mb-2">
                        <i class="fab fa-linkedin mr-2"></i>LinkedIn URL
                    </label>
                    <input type="url" id="linkedin_url" name="linkedin_url" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" value="{{ old('linkedin_url', $profile?->linkedin_url) }}">
                </div>
            </div>

            <div class="mb-6">
                <label for="self_intro_text" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user mr-2"></i>Self Introduction
                </label>
                <textarea id="self_intro_text" name="self_intro_text" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('self_intro_text', $profile?->self_intro_text) }}</textarea>
            </div>

            <div class="mb-6">
                <label for="resume" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-file-upload mr-2"></i>Resume (PDF or TXT)
                </label>
                <input type="file" id="resume" name="resume" accept=".pdf,.txt" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                @if($profile?->resume_path)
                    <p class="mt-2 text-sm text-gray-600">Current: {{ basename($profile->resume_path) }}</p>
                @endif
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-pink-700 transition">
                    <i class="fas fa-save mr-2"></i>Save & Generate Skill Map
                </button>
                <a href="{{ route('candidate.dashboard') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

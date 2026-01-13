@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-100 to-cyan-100 py-12 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Post a New Job</h1>
            <p class="text-gray-600">Create an opportunity for talented candidates</p>
        </div>

        <form method="POST" action="{{ route('recruiter.jobs.store') }}">
            @csrf

            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-briefcase mr-2"></i>Job Title
                </label>
                <input type="text" id="title" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="{{ old('title') }}" required>
            </div>

            <div class="mb-6">
                <label for="location" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-map-marker-alt mr-2"></i>Location
                </label>
                <input type="text" id="location" name="location" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="{{ old('location') }}" placeholder="e.g. Remote, New York, London">
            </div>

            <div class="mb-6">
                <label for="required_skills" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tools mr-2"></i>Required Skills (comma separated)
                </label>
                <input type="text" id="required_skills" name="required_skills" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="{{ old('required_skills') }}" placeholder="e.g. PHP, Laravel, MySQL">
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-align-left mr-2"></i>Job Description
                </label>
                <textarea id="description" name="description" rows="8" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
                    <i class="fas fa-save mr-2"></i> Post Job
                </button>
                <a href="{{ route('recruiter.jobs.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

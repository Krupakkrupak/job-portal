@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Add Review</h1>
        <div class="flex items-center gap-3 text-gray-600">
            <span>For:</span>
            <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">{{ $application->candidateProfile->user->name }}</span>
            <span>—</span>
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">{{ $application->jobPosting->title }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('recruiter.reviews.store', $application) }}" class="bg-white rounded-xl shadow-lg p-6">
        @csrf
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="type" class="block text-gray-700 font-medium mb-2">Review Type</label>
                <select id="type" name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                    <option value="">Select type</option>
                    <option value="tech">Tech Review</option>
                    <option value="hr">HR Review</option>
                </select>
            </div>
            <div>
                <label for="score" class="block text-gray-700 font-medium mb-2">Score (0-100)</label>
                <input type="number" id="score" name="score" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" min="0" max="100" required>
            </div>
        </div>
        <div class="mb-6">
            <label for="comments" class="block text-gray-700 font-medium mb-2">Comments</label>
            <textarea id="comments" name="comments" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
                <i class="fas fa-check mr-2"></i> Submit Review
            </button>
            <a href="{{ route('recruiter.reviews.index', $application) }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                <i class="fas fa-times mr-2"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection

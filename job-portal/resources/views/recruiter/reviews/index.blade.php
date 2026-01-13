@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Reviews</h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600">For:</span>
                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">{{ $application->candidateProfile->user->name }}</span>
                <span class="text-gray-400">—</span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">{{ $application->jobPosting->title }}</span>
            </div>
        </div>
        <a href="{{ route('recruiter.reviews.create', $application) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
            <i class="fas fa-plus"></i> Add Review
        </a>
    </div>

    @if($reviews->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">No reviews yet.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($reviews as $review)
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ ucfirst($review->type) }} Review</h3>
                            <p class="text-sm text-gray-600">by {{ $review->reviewer->name }}</p>
                        </div>
                        <div class="text-right">
                            <div class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full text-sm font-bold">
                                {{ $review->score }}/100
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $review->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>
                    @if($review->comments)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $review->comments }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('recruiter.funnel.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
            <i class="fas fa-arrow-left"></i> Back to Funnel
        </a>
    </div>
</div>
@endsection

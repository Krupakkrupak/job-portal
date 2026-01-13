@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Available Jobs</h1>
        <p class="text-gray-600">Discover opportunities that match your skills</p>
    </div>

    @if($jobs->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">No jobs available at the moment.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($jobs as $job)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-lg font-bold text-gray-800">{{ $job->title }}</h3>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">{{ $job->location ?? 'Remote' }}</span>
                        </div>
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($job->description, 150) }}</p>
                        @if($job->required_skills)
                            <div class="mb-4">
                                <p class="text-sm text-gray-700 font-medium mb-2">Required Skills</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach(explode(',', $job->required_skills) as $skill)
                                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs">{{ trim($skill) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('jobs.apply', $job->id) }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-700 hover:to-emerald-700 transition">
                                <i class="fas fa-paper-plane mr-2"></i>Apply Now
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

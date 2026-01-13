@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Hiring Funnel</h1>
        <p class="text-gray-600">Track candidates through each stage of the hiring process</p>
    </div>

    @if($applications->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">No applications yet. Post jobs and wait for candidates to apply.</p>
        </div>
    @else
        @foreach($stages as $stage)
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <span class="w-3 h-3 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"></span>
                    {{ $stage }}
                    <span class="text-sm text-gray-500">({{ $applications->where('status', $stage)->count() }})</span>
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($applications->where('status', $stage) as $app)
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 card-hover">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($app->candidateProfile->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $app->candidateProfile->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $app->jobPosting->title }}</p>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-3">
                                <div class="text-sm">
                                    <span class="text-gray-600">Total:</span>
                                    <span class="font-bold text-blue-600">{{ $app->total_score }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-600">Comm:</span>
                                    <span class="font-bold text-purple-600">{{ $app->communication_score }}</span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('recruiter.reviews.index', $app) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition">
                                    <i class="fas fa-comments"></i> Reviews
                                </a>
                            </div>
                            <form method="POST" action="{{ route('recruiter.funnel.update_stage', $app) }}" class="mt-3">
                                @csrf
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent" onchange="this.form.submit()">
                                    @foreach($stages as $s)
                                        <option value="{{ $s }}" {{ $app->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                    <option value="Rejected" {{ $app->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection

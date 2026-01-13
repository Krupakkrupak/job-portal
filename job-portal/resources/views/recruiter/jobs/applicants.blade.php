@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Applicants</h1>
            <div class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">{{ $job->title }}</div>
        </div>
        <p class="text-gray-600">Review and manage candidates who applied for this position</p>
    </div>

    @if($applications->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">No applications yet.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Candidate</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-center font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Technical</th>
                            <th class="px-6 py-4 text-center font-semibold">Communication</th>
                            <th class="px-6 py-4 text-center font-semibold">Total</th>
                            <th class="px-6 py-4 text-left font-semibold">Applied</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr class="{{ $loop->index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-blue-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ substr($app->candidateProfile->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $app->candidateProfile->user->name }}</p>
                                            <p class="text-sm text-gray-600">{{ $app->candidateProfile->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $app->candidateProfile->user->email }}</td>
                                <td class="px-6 py-4 text-center">
                                    @switch($app->status)
                                        @case('Applied')
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">Applied</span>
                                        @break
                                        @case('Shortlisted')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">Shortlisted</span>
                                        @break
                                        @case('Technical Checked')
                                            <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs">Technical Checked</span>
                                        @break
                                        @case('HR Checked')
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">HR Checked</span>
                                        @break
                                        @case('Selected')
                                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs">Selected</span>
                                        @break
                                        @case('Rejected')
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs">Rejected</span>
                                        @break
                                        @default
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">{{ $app->status }}</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">{{ $app->technical_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">{{ $app->communication_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">{{ $app->total_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $app->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('recruiter.jobs.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
            <i class="fas fa-arrow-left"></i> Back to Jobs
        </a>
    </div>
</div>
@endsection

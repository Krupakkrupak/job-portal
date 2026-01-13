@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">My Applications</h1>
        <p class="text-gray-600">Track your job applications and their status</p>
    </div>

    @if($applications->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">You haven't applied to any jobs yet.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Job Title</th>
                            <th class="px-6 py-4 text-left font-semibold">Company</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Score</th>
                            <th class="px-6 py-4 text-left font-semibold">Applied</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr class="{{ $loop->index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-purple-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $app->jobPosting->title }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $app->jobPosting->recruiterProfile->company_name ?? '-' }}</td>
                                <td class="px-6 py-4">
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
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ $app->total_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $app->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

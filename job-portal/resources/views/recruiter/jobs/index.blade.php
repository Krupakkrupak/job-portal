@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Job Posts</h1>
            <a href="{{ route('recruiter.jobs.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition">
                <i class="fas fa-plus"></i> Create Job
            </a>
        </div>
    </div>

    @if($jobs->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="text-yellow-700">You haven't posted any jobs yet.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Title</th>
                            <th class="px-6 py-4 text-left font-semibold">Location</th>
                            <th class="px-6 py-4 text-center font-semibold">Status</th>
                            <th class="px-6 py-4 text-left font-semibold">Posted</th>
                            <th class="px-6 py-4 text-center font-semibold">Applicants</th>
                            <th class="px-6 py-4 text-center font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jobs as $job)
                            <tr class="{{ $loop->index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-blue-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $job->title }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $job->location ?? 'Remote' }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($job->is_active)
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $job->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">{{ $job->applications_count ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('recruiter.jobs.applicants', $job->id) }}" class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition">
                                        <i class="fas fa-users"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

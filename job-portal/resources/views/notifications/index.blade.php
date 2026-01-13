@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Notifications</h1>
            <form method="POST" action="{{ route('notifications.mark_all_read') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-lg hover:from-gray-700 hover:to-gray-800 transition">
                    <i class="fas fa-check-double"></i> Mark All Read
                </button>
            </form>
        </div>
    </div>

    @if($notifications->isEmpty())
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded">
            <p class="text-blue-700">No notifications.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($notifications as $notif)
                <div class="bg-white rounded-xl shadow-lg p-6 {{ $notif->read ? 'bg-gray-50' : '' }} card-hover">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $notif->title }}</h3>
                            <p class="text-gray-600 mb-3">{{ $notif->message }}</p>
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span><i class="fas fa-clock"></i> {{ $notif->created_at->format('Y-m-d H:i') }}</span>
                                @if($notif->read)
                                    <span class="text-green-600"><i class="fas fa-check-circle"></i> Read</span>
                                @else
                                    <span class="text-blue-600 font-semibold"><i class="fas fa-circle"></i> Unread</span>
                                @endif
                            </div>
                        </div>
                        @if(!$notif->read)
                            <form method="POST" action="{{ route('notifications.mark_read', $notif) }}" class="ml-4">
                                @csrf
                                <button type="submit" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                                    <i class="fas fa-check"></i> Mark Read
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection

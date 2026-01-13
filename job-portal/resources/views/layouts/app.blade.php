<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Job Portal') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .notification-dot { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>
</head>
<body class="bg-gray-50">
<nav class="gradient-bg shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a class="text-white text-2xl font-bold flex items-center gap-2" href="{{ url('/') }}">
                <i class="fas fa-briefcase"></i> JobPortal
            </a>
            <div class="flex items-center gap-6">
                @guest
                    <a class="text-white hover:text-gray-200 transition" href="{{ route('login') }}">Login</a>
                    <a class="bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition" href="{{ route('register') }}">Register</a>
                @else
                    @if(Auth::user()->role === 'candidate')
                        <a class="text-white hover:text-gray-200 transition" href="{{ route('candidate.dashboard') }}">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                        <a class="text-white hover:text-gray-200 transition" href="{{ route('jobs.index') }}">
                            <i class="fas fa-search"></i> Jobs
                        </a>
                        <a class="text-white hover:text-gray-200 transition" href="{{ route('candidate.applications.index') }}">
                            <i class="fas fa-file-alt"></i> Applications
                        </a>
                        <a class="text-white hover:text-gray-200 transition relative" href="{{ route('notifications.index') }}">
                            <i class="fas fa-bell"></i> Notifications
                            @if(Auth::user()->notifications()->where('read', false)->exists())
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center notification-dot">
                                    {{ Auth::user()->notifications()->where('read', false)->count() }}
                                </span>
                            @endif
                        </a>
                    @elseif(Auth::user()->role === 'recruiter')
                        <a class="text-white hover:text-gray-200 transition" href="{{ route('recruiter.dashboard') }}">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                        <a class="text-white hover:text-gray-200 transition" href="{{ route('recruiter.funnel.index') }}">
                            <i class="fas fa-filter"></i> Funnel
                        </a>
                    @endif
                    <a class="text-white hover:text-gray-200 transition" href="{{ route('leaderboard.index') }}">
                        <i class="fas fa-trophy"></i> Leaderboard
                    </a>
                    <div class="relative group">
                        <button class="text-white hover:text-gray-200 transition flex items-center gap-2">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-bell mr-2"></i> Notifications
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('warning'))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded">
            <p>{{ session('warning') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<footer class="gradient-bg text-white py-6 mt-12">
    <div class="container mx-auto px-4 text-center">
        <p>&copy; {{ date('Y') }} JobPortal. All rights reserved.</p>
    </div>
</footer>
</body>
</html>

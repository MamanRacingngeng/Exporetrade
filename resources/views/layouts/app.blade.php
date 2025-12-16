<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Exporetrade') - Exporetrade</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 min-h-screen">
    <header class="bg-white/80 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-200/50 animate-fade-in-down">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('landing') }}" class="text-2xl font-bold text-gradient hover:scale-105 transition-transform duration-300">Exporetrade</a>
                <nav class="flex items-center gap-4">
                    @auth
                        <span class="text-gray-700 font-medium">Hi, <strong class="text-blue-600">{{ auth()->user()->name }}</strong></span>
                        @if(auth()->user()->isBuyer())
                            <a href="{{ route('buyer.requests.index') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 relative group">
                                Permintaan Saya
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                            </a>
                            <a href="{{ route('buyer.suppliers.index') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 relative group">
                                Daftar Supplier
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 relative group">
                                Dashboard
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:scale-105 transition-transform duration-200">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200">Login</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-purple-700 font-medium shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 btn-modern">Register</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-400 to-green-600 text-white px-6 py-4 rounded-lg mb-6 shadow-lg animate-fade-in-down flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-gradient-to-r from-red-400 to-red-600 text-white px-6 py-4 rounded-lg mb-6 shadow-lg animate-fade-in-down flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-gradient-to-r from-red-400 to-red-600 text-white px-6 py-4 rounded-lg mb-6 shadow-lg animate-fade-in-down">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="animate-fade-in">
            @yield('content')
        </div>
    </main>

    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white mt-12 py-8 animate-fade-in-up">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-300">&copy; {{ date('Y') }} Exporetrade. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Scroll reveal animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>


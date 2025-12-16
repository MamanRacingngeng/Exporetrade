@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Hero Section with Dashboard Image Background -->
    @php
        $dashboardImage = null;
        
        // Prioritas: gambardashboard.jpg terlebih dahulu, lalu dashboard.*
        $possibleNames = [
            'gambardashboard.jpg',
            'gambardashboard.JPG',
            'gambardashboard.jpeg',
            'gambardashboard.jpeg',
            'dashboard.jpg',
            'dashboard.png',
            'dashboard.webp'
        ];
        
        foreach ($possibleNames as $filename) {
            $imagePath = public_path("images/{$filename}");
            if (file_exists($imagePath)) {
                $dashboardImage = asset("images/{$filename}");
                break;
            }
        }
    @endphp

    @if($dashboardImage)
    <div class="mb-20 animate-fade-in-down">
        <div class="dashboard-image-container group relative overflow-hidden rounded-3xl">
            <!-- Gradient Border Effect - Export Theme (Blue/Cyan/Teal) -->
            <div class="gradient-border-export">
                <div class="gradient-border-content">
                    <!-- Image with Loading Animation -->
                    <div class="relative overflow-hidden">
                        <img src="{{ $dashboardImage }}" 
                             alt="Export Trade Dashboard - Shipping Containers" 
                             class="w-full h-auto object-cover dashboard-image-loading transition-transform duration-700 group-hover:scale-105"
                             style="min-height: 550px; max-height: 750px; object-position: center center; width: 100%; display: block;"
                             loading="eager"
                             onerror="console.error('Gambar gagal dimuat. Path:', this.src);"
                             onload="console.log('Gambar berhasil dimuat:', this.src); this.classList.add('dashboard-image-loading')">
                        
                        <!-- Shine Effect on Hover -->
                        <div class="dashboard-image-shine"></div>
                    </div>
                    
                    <!-- Dark Gradient Overlay for better text readability -->
                    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70 z-10 pointer-events-none"></div>
                    
                    <!-- Hero Content Overlay -->
                    <div class="absolute inset-0 z-20 flex items-center">
                        <div class="container mx-auto px-6 md:px-12 lg:px-20 xl:px-24 py-16 md:py-20 lg:py-28">
                            <div class="max-w-3xl lg:max-w-4xl">
                                <!-- Hero Text Content -->
                                <div class="space-y-6 md:space-y-8 lg:space-y-10 animate-fade-in-up">
                                    <h1 class="text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-extrabold mb-4 text-white drop-shadow-2xl leading-[1.1] tracking-tight">
                                        <span class="bg-gradient-to-r from-white via-blue-100 to-cyan-100 bg-clip-text text-transparent">
                                            Exporetrade
                                        </span>
                                    </h1>
                                    
                                    <p class="text-xl md:text-2xl lg:text-3xl xl:text-4xl font-bold text-white drop-shadow-xl mb-4 leading-relaxed">
                                        Your Global Product Sourcing Partner
                                    </p>
                                    
                                    <p class="text-base md:text-lg lg:text-xl xl:text-2xl text-white/95 drop-shadow-lg mb-8 lg:mb-12 leading-relaxed max-w-2xl">
                                        Kami membantu buyer domestik dan internasional memenuhi kebutuhan produk apa pun
                                        melalui jaringan supplier terpercaya. Fokus kami adalah solusi, bukan sekadar jualan produk.
                                    </p>

                                    <!-- CTA Buttons -->
                                    <div class="flex flex-col sm:flex-row gap-4 md:gap-5 lg:gap-6 animate-fade-in-up animate-delay-400">
                                        @auth
                                            @if(auth()->user()->isBuyer())
                                                <a href="{{ route('buyer.requests.create') }}" 
                                                   class="px-8 py-4 md:px-10 md:py-5 lg:px-12 lg:py-6 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl hover:from-blue-700 hover:to-purple-700 font-bold text-base md:text-lg lg:text-xl shadow-2xl hover:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] transition-all duration-300 hover:scale-105 btn-modern flex items-center justify-center gap-3 backdrop-blur-sm border border-white/20">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Ajukan Kebutuhan Produk
                                                </a>
                                                <a href="{{ route('buyer.suppliers.index') }}" 
                                                   class="px-8 py-4 md:px-10 md:py-5 lg:px-12 lg:py-6 bg-white/20 backdrop-blur-md text-white rounded-2xl hover:bg-white/30 font-bold text-base md:text-lg lg:text-xl shadow-2xl hover:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] transition-all duration-300 hover:scale-105 btn-modern flex items-center justify-center gap-3 border border-white/30">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    Lihat Supplier
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('register', ['role' => 'buyer']) }}" 
                                               class="px-8 py-4 md:px-10 md:py-5 lg:px-12 lg:py-6 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl hover:from-blue-700 hover:to-purple-700 font-bold text-base md:text-lg lg:text-xl shadow-2xl hover:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] transition-all duration-300 hover:scale-105 btn-modern flex items-center justify-center gap-3 backdrop-blur-sm border border-white/20">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                Daftar sebagai Buyer
                                            </a>
                                            <a href="{{ route('register', ['role' => 'supplier']) }}" 
                                               class="px-8 py-4 md:px-10 md:py-5 lg:px-12 lg:py-6 bg-white/20 backdrop-blur-md text-white rounded-2xl hover:bg-white/30 font-bold text-base md:text-lg lg:text-xl shadow-2xl hover:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] transition-all duration-300 hover:scale-105 btn-modern flex items-center justify-center gap-3 border border-white/30">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                Daftar sebagai Supplier
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative Badges -->
                    <div class="absolute top-6 right-6 z-30">
                        <div class="glass-effect rounded-full px-5 py-2.5 shadow-xl flex items-center gap-2.5 backdrop-blur-md">
                            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-xs font-bold text-white drop-shadow-md">Global Trade</span>
                        </div>
                    </div>
                    
                    <div class="absolute top-6 left-6 z-30 opacity-90">
                        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-lg px-3 py-2 border border-white/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span class="text-xs font-semibold text-white">International Shipping</span>
                        </div>
                    </div>
                    
                    <!-- Decorative Corner Elements -->
                    <div class="absolute top-0 left-0 w-40 h-40 bg-gradient-to-br from-blue-600/30 via-cyan-500/20 to-transparent rounded-br-full z-10 pointer-events-none"></div>
                    <div class="absolute bottom-0 right-0 w-40 h-40 bg-gradient-to-tl from-teal-600/30 via-blue-500/20 to-transparent rounded-tl-full z-10 pointer-events-none"></div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Fallback Hero Section if no image -->
    <div class="text-center py-20 md:py-28 mb-20 animate-fade-in-down">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-gradient animate-fade-in-up">
            Exporetrade
        </h1>
        <p class="text-2xl md:text-4xl font-semibold text-gray-800 mb-4 animate-fade-in-up animate-delay-200">
            Your Global Product Sourcing Partner
        </p>
        <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-3xl mx-auto animate-fade-in-up animate-delay-300">
            Kami membantu buyer domestik dan internasional memenuhi kebutuhan produk apa pun
            melalui jaringan supplier terpercaya. Fokus kami adalah solusi, bukan sekadar jualan produk.
        </p>

        <div class="flex justify-center gap-4 flex-wrap animate-fade-in-up animate-delay-400">
            @auth
                @if(auth()->user()->isBuyer())
                    <a href="{{ route('buyer.requests.create') }}" 
                       class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Ajukan Kebutuhan Produk
                    </a>
                    <a href="{{ route('buyer.suppliers.index') }}" 
                       class="px-8 py-4 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-xl hover:from-green-700 hover:to-teal-700 font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Lihat Supplier
                    </a>
                @endif
            @else
                <a href="{{ route('register', ['role' => 'buyer']) }}" 
                   class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Daftar sebagai Buyer
                </a>
                <a href="{{ route('register', ['role' => 'supplier']) }}" 
                   class="px-8 py-4 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-xl hover:from-green-700 hover:to-teal-700 font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    Daftar sebagai Supplier
                </a>
            @endauth
        </div>
    </div>
    @endif

    <!-- Features Section -->
    <div class="mt-20 grid md:grid-cols-3 gap-8">
        <div class="card-modern p-8 text-center hover-lift animate-fade-in-up animate-delay-500 group">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Permintaan Produk</h3>
            <p class="text-gray-600 leading-relaxed">Sampaikan kebutuhan produk Anda, dan kami akan menghadirkan solusinya dengan cepat dan efisien.</p>
        </div>
        
        <div class="card-modern p-8 text-center hover-lift animate-fade-in-up animate-delay-600 group">
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Jaringan Supplier</h3>
            <p class="text-gray-600 leading-relaxed">Akses ke jaringan supplier terpercaya dan terverifikasi untuk berbagai jenis produk dari seluruh dunia.</p>
        </div>
        
        <div class="card-modern p-8 text-center hover-lift animate-fade-in-up animate-delay-700 group">
            <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Fulfillment Service</h3>
            <p class="text-gray-600 leading-relaxed">Layanan pemenuhan kebutuhan lengkap dari analisis, negosiasi, hingga pengiriman produk.</p>
        </div>
    </div>
</div>
@endsection


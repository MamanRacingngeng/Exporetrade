@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-8 animate-fade-in-down">
    <h1 class="text-4xl font-bold mb-2 text-gradient">Dashboard Admin</h1>
    <p class="text-gray-600">Selamat datang kembali! Berikut ringkasan aktivitas sistem.</p>
</div>

<!-- Modern Stats Overview Hero -->
<div class="mb-10 animate-fade-in-down">
    <div class="relative overflow-hidden rounded-3xl shadow-2xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 p-8 md:p-12">
        <!-- Animated Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-300 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1.5s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-blue-300 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 0.75s;"></div>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <!-- Left: Welcome Text -->
                <div class="flex-1 text-center md:text-left">
                    <div class="flex items-center gap-3 mb-4 justify-center md:justify-start">
                        <div class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl md:text-4xl font-bold text-white mb-1 drop-shadow-lg">Overview Sistem</h2>
                            <p class="text-white/90 text-sm md:text-base">Ringkasan aktivitas dan statistik platform</p>
                        </div>
                    </div>
                </div>
                
                <!-- Right: Quick Stats -->
                <div class="flex flex-wrap gap-4 justify-center md:justify-end">
                    <div class="bg-white/20 backdrop-blur-md rounded-2xl px-6 py-4 border border-white/30 shadow-xl">
                        <div class="text-white/80 text-xs font-semibold mb-1">Total Permintaan</div>
                        <div class="text-3xl font-bold text-white">{{ $stats['total_requests'] }}</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md rounded-2xl px-6 py-4 border border-white/30 shadow-xl">
                        <div class="text-white/80 text-xs font-semibold mb-1">Total Users</div>
                        <div class="text-3xl font-bold text-white">{{ $stats['total_buyers'] + $stats['total_suppliers'] }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Progress Indicators -->
            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-white/80 text-xs font-medium">Pending</span>
                        <span class="text-white text-sm font-bold">{{ $stats['pending_analysis'] }}</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-yellow-400 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['total_requests'] > 0 ? ($stats['pending_analysis'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-white/80 text-xs font-medium">Diproses</span>
                        <span class="text-white text-sm font-bold">{{ $stats['processing'] }}</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-purple-400 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['total_requests'] > 0 ? ($stats['processing'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-white/80 text-xs font-medium">Dikirim</span>
                        <span class="text-white text-sm font-bold">{{ $stats['shipped'] }}</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-indigo-400 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['total_requests'] > 0 ? ($stats['shipped'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-white/80 text-xs font-medium">Selesai</span>
                        <span class="text-white text-sm font-bold">{{ $stats['completed'] }}</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-green-400 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['total_requests'] > 0 ? ($stats['completed'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-100 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-blue-100 rounded-xl group-hover:bg-blue-200 transition-colors">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Total</span>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Total Permintaan</h3>
        <p class="text-4xl font-bold text-blue-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['total_requests'] }}</p>
    </div>
    
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-200 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-yellow-100 rounded-xl group-hover:bg-yellow-200 transition-colors">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-3 py-1 rounded-full">Pending</span>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Menunggu Analisis</h3>
        <p class="text-4xl font-bold text-yellow-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['pending_analysis'] }}</p>
    </div>
    
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-300 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-purple-100 rounded-xl group-hover:bg-purple-200 transition-colors">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <span class="text-xs font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Active</span>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Diproses</h3>
        <p class="text-4xl font-bold text-purple-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['processing'] }}</p>
    </div>
    
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-400 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-green-100 rounded-xl group-hover:bg-green-200 transition-colors">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Done</span>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Selesai</h3>
        <p class="text-4xl font-bold text-green-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['completed'] }}</p>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-500 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-indigo-100 rounded-xl group-hover:bg-indigo-200 transition-colors">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Total Buyers</h3>
        <p class="text-4xl font-bold text-indigo-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['total_buyers'] }}</p>
    </div>
    
    <div class="card-modern p-6 hover-lift animate-fade-in-up animate-delay-500 group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-teal-100 rounded-xl group-hover:bg-teal-200 transition-colors">
                <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
        </div>
        <h3 class="text-gray-600 mb-2 text-sm font-medium">Total Suppliers</h3>
        <p class="text-4xl font-bold text-teal-600 group-hover:scale-110 transition-transform duration-300">{{ $stats['total_suppliers'] }}</p>
    </div>
</div>

<div class="card-modern p-6 animate-fade-in-up animate-delay-500">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Permintaan Terbaru</h2>
        <div class="w-12 h-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></div>
    </div>
    @if($recentRequests->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <p class="text-gray-600 text-lg">Belum ada permintaan.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Buyer</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentRequests as $index => $request)
                        <tr class="hover:bg-blue-50 transition-colors duration-200 scroll-reveal" style="animation-delay: {{ $index * 0.1 }}s">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $request->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-gray-700">{{ $request->buyer->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    @if($request->status === 'pending_analysis') bg-yellow-100 text-yellow-800 animate-pulse-slow
                                    @elseif($request->status === 'offered') bg-blue-100 text-blue-800
                                    @elseif($request->status === 'processing') bg-purple-100 text-purple-800
                                    @elseif($request->status === 'shipped') bg-indigo-100 text-indigo-800
                                    @elseif($request->status === 'completed') bg-green-100 text-green-800
                                    @endif">
                                    {{ $request->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                {{ $request->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.requests.show', $request) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium hover:scale-110 transition-transform duration-200 inline-flex items-center gap-1">
                                    Detail
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection


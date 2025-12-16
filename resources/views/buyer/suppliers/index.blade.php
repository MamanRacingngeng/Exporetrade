@extends('layouts.app')

@section('title', 'Daftar Supplier')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex justify-between items-center animate-fade-in-down">
        <div>
            <h1 class="text-4xl font-bold text-gradient mb-2">Daftar Supplier</h1>
            <p class="text-gray-600">Temukan supplier terpercaya untuk kebutuhan bisnis Anda</p>
        </div>
        <a href="{{ route('buyer.requests.index') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Permintaan
        </a>
    </div>

    @if($featuredSuppliers->count() > 0)
        <div class="mb-12 animate-fade-in-up">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <span class="text-2xl">⭐</span>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Supplier Rekomendasi</h2>
                    <p class="text-gray-600 text-sm">Supplier pilihan dengan kualitas terbaik</p>
                </div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredSuppliers as $index => $supplier)
                    <div class="card-modern border-2 border-yellow-300 hover:border-yellow-400 scroll-reveal animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">{{ $supplier->supplierProfile->company_name ?? $supplier->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $supplier->name }}</p>
                                </div>
                                <span class="px-3 py-1 text-xs rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-white font-semibold shadow-lg animate-pulse-slow flex items-center gap-1">
                                    <span>⭐</span>
                                    <span>Recommended</span>
                                </span>
                            </div>
                            
                            @if($supplier->supplierProfile)
                                <div class="space-y-2 text-sm text-gray-600 mb-6">
                                    @if($supplier->supplierProfile->country)
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <strong>Negara:</strong> {{ $supplier->supplierProfile->country }}
                                        </p>
                                    @endif
                                    @if($supplier->supplierProfile->contact_person)
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <strong>Contact:</strong> {{ $supplier->supplierProfile->contact_person }}
                                        </p>
                                    @endif
                                    @if($supplier->supplierProfile->phone)
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            <strong>Telepon:</strong> {{ $supplier->supplierProfile->phone }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <a href="{{ route('buyer.suppliers.show', $supplier) }}" 
                               class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 btn-modern">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="animate-fade-in-up animate-delay-300">
        <div class="flex items-center gap-3 mb-6">
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Semua Supplier</h2>
                <p class="text-gray-600 text-sm">Jelajahi semua supplier yang tersedia</p>
            </div>
        </div>
        
        @if($otherSuppliers->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($otherSuppliers as $index => $supplier)
                    <div class="card-modern scroll-reveal animate-fade-in-up" style="animation-delay: {{ ($index % 6) * 0.1 }}s">
                        <div class="p-6">
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">{{ $supplier->supplierProfile->company_name ?? $supplier->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $supplier->name }}</p>
                            </div>
                            
                            @if($supplier->supplierProfile)
                                <div class="space-y-2 text-sm text-gray-600 mb-6">
                                    @if($supplier->supplierProfile->country)
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <strong>Negara:</strong> {{ $supplier->supplierProfile->country }}
                                        </p>
                                    @endif
                                    @if($supplier->supplierProfile->contact_person)
                                        <p class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <strong>Contact:</strong> {{ $supplier->supplierProfile->contact_person }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <a href="{{ route('buyer.suppliers.show', $supplier) }}" 
                               class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 btn-modern">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex justify-center">
                <div class="animate-fade-in-up">
                    {{ $otherSuppliers->links() }}
                </div>
            </div>
        @else
            <div class="card-modern p-12 text-center animate-fade-in-up">
                <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <p class="text-gray-600 text-lg">Belum ada supplier tersedia.</p>
            </div>
        @endif
    </div>
</div>
@endsection


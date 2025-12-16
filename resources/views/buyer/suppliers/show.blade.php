@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 animate-fade-in-down">
        <a href="{{ route('buyer.suppliers.index') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Supplier
        </a>
    </div>

    <div class="card-modern p-8 animate-scale-in">
        <div class="flex items-start justify-between mb-8 pb-6 border-b border-gray-200">
            <div>
                <h1 class="text-4xl font-bold text-gradient mb-2">{{ $supplier->supplierProfile->company_name ?? $supplier->name }}</h1>
                <p class="text-gray-600 text-lg">{{ $supplier->name }}</p>
            </div>
            @if($supplier->supplierProfile && $supplier->supplierProfile->is_featured)
                <span class="px-4 py-2 text-sm rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-white font-semibold shadow-lg animate-pulse-slow flex items-center gap-2">
                    <span>⭐</span>
                    <span>Recommended</span>
                </span>
            @endif
        </div>

        @if($supplier->supplierProfile)
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Email</h3>
                    <p class="text-gray-900">{{ $supplier->email }}</p>
                </div>
                @if($supplier->supplierProfile->country)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Negara</h3>
                        <p class="text-gray-900">{{ $supplier->supplierProfile->country }}</p>
                    </div>
                @endif
                @if($supplier->supplierProfile->contact_person)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Contact Person</h3>
                        <p class="text-gray-900">{{ $supplier->supplierProfile->contact_person }}</p>
                    </div>
                @endif
                @if($supplier->supplierProfile->phone)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Telepon</h3>
                        <p class="text-gray-900">{{ $supplier->supplierProfile->phone }}</p>
                    </div>
                @endif
            </div>

            @if($supplier->supplierProfile->notes)
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Catatan</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $supplier->supplierProfile->notes }}</p>
                </div>
            @endif
        @else
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2">Email</h3>
                <p class="text-gray-900">{{ $supplier->email }}</p>
            </div>
        @endif

        <div class="mt-8 flex gap-4">
            <a href="{{ route('buyer.requests.create') }}" 
               class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajukan Permintaan Produk
            </a>
            <a href="{{ route('buyer.suppliers.index') }}" 
               class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection


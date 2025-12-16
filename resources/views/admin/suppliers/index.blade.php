@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
<div class="mb-8 flex justify-between items-center animate-fade-in-down">
    <div>
        <h1 class="text-4xl font-bold text-gradient mb-2">Manajemen Supplier</h1>
        <p class="text-gray-600">Kelola dan promosikan supplier untuk meningkatkan penjualan</p>
    </div>
    <div class="flex gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:scale-105 transition-transform duration-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Dashboard
        </a>
        <a href="{{ route('admin.suppliers.create') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 btn-modern flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Supplier
        </a>
    </div>
</div>

@if($suppliers->isEmpty())
    <div class="card-modern p-12 text-center animate-fade-in-up">
        <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <p class="text-gray-600 text-lg mb-4">Belum ada supplier terdaftar.</p>
        <a href="{{ route('admin.suppliers.create') }}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline inline-flex items-center gap-2">
            Tambah supplier pertama
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
@else
    <div class="card-modern overflow-hidden animate-fade-in-up">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Perusahaan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Negara</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($suppliers as $index => $supplier)
                        <tr class="hover:bg-blue-50 transition-colors duration-200 scroll-reveal" style="animation-delay: {{ $index * 0.05 }}s">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $supplier->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $supplier->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                {{ $supplier->supplierProfile->company_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                {{ $supplier->supplierProfile->country ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($supplier->supplierProfile && $supplier->supplierProfile->is_featured)
                                    <span class="px-3 py-1 text-xs rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-white font-semibold shadow-lg animate-pulse-slow flex items-center gap-1 w-fit">
                                        <span>⭐</span>
                                        <span>Recommended</span>
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600 font-medium">
                                        Normal
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <a href="{{ route('admin.suppliers.show', $supplier) }}" 
                                       class="text-blue-600 hover:text-blue-800 font-medium hover:scale-110 transition-transform duration-200">Detail</a>
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}" 
                                       class="text-green-600 hover:text-green-800 font-medium hover:scale-110 transition-transform duration-200">Edit</a>
                                    @if($supplier->supplierProfile && $supplier->supplierProfile->is_featured)
                                        <form action="{{ route('admin.suppliers.demote', $supplier) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-orange-600 hover:text-orange-800 font-medium hover:scale-110 transition-transform duration-200" title="Hapus dari rekomendasi">Hapus Rekomendasi</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.suppliers.promote', $supplier) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-800 font-medium hover:scale-110 transition-transform duration-200" title="Promosikan ke rekomendasi">⭐ Promosikan</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:scale-110 transition-transform duration-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 flex justify-center animate-fade-in-up">
        {{ $suppliers->links() }}
    </div>
@endif
@endsection


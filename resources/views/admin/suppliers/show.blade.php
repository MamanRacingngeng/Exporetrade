@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.suppliers.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke daftar</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Detail Supplier</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Nama</h3>
                <p class="text-gray-900">{{ $supplier->name }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Email</h3>
                <p class="text-gray-900">{{ $supplier->email }}</p>
            </div>
            @if($supplier->supplierProfile)
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Nama Perusahaan</h3>
                    <p class="text-gray-900">{{ $supplier->supplierProfile->company_name }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Negara</h3>
                    <p class="text-gray-900">{{ $supplier->supplierProfile->country ?: '-' }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Contact Person</h3>
                    <p class="text-gray-900">{{ $supplier->supplierProfile->contact_person ?: '-' }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Telepon</h3>
                    <p class="text-gray-900">{{ $supplier->supplierProfile->phone ?: '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <h3 class="font-semibold text-gray-700 mb-2">Catatan</h3>
                    <p class="text-gray-900">{{ $supplier->supplierProfile->notes ?: '-' }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Status Rekomendasi</h3>
                    @if($supplier->supplierProfile->is_featured)
                        <p class="text-gray-900">
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                                ⭐ Recommended
                            </span>
                        </p>
                        @if($supplier->supplierProfile->priority)
                            <p class="text-sm text-gray-600 mt-1">Priority: {{ $supplier->supplierProfile->priority }}</p>
                        @endif
                        @if($supplier->supplierProfile->featured_until)
                            <p class="text-sm text-gray-600 mt-1">Hingga: {{ $supplier->supplierProfile->featured_until->format('d M Y') }}</p>
                        @endif
                    @else
                        <p class="text-gray-900">
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                Normal
                            </span>
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Edit
            </a>
            @if($supplier->supplierProfile && $supplier->supplierProfile->is_featured)
                <form action="{{ route('admin.suppliers.demote', $supplier) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700">
                        Hapus dari Rekomendasi
                    </button>
                </form>
            @else
                <button onclick="document.getElementById('promoteModal').classList.remove('hidden')" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                    ⭐ Promosikan ke Rekomendasi
                </button>
            @endif
        </div>
    </div>

    <!-- Promote Modal -->
    @if(!$supplier->supplierProfile || !$supplier->supplierProfile->is_featured)
    <div id="promoteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Promosikan Supplier ke Rekomendasi</h3>
                <form action="{{ route('admin.suppliers.promote', $supplier) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Priority (0-100)</label>
                        <input type="number" name="priority" min="0" max="100" value="50" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Semakin tinggi priority, semakin di atas tampilan</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Featured Until (Opsional)</label>
                        <input type="date" name="featured_until" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan untuk promosi permanen</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                            Promosikan
                        </button>
                        <button type="button" onclick="document.getElementById('promoteModal').classList.add('hidden')" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
        </div>
    </div>
</div>
@endsection


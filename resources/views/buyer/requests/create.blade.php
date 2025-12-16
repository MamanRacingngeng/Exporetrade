@extends('layouts.app')

@section('title', 'Ajukan Kebutuhan Produk')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Form Pengajuan Kebutuhan Produk</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <form action="{{ route('buyer.requests.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-semibold">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="product_name" value="{{ old('product_name') }}" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('product_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-semibold">Spesifikasi</label>
                <textarea name="specification" rows="4"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('specification') }}</textarea>
                @error('specification')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-semibold">Jumlah</label>
                <input type="number" name="quantity" value="{{ old('quantity') }}" min="1"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('quantity')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-semibold">Negara Tujuan</label>
                <input type="text" name="destination_country" value="{{ old('destination_country') }}"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('destination_country')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-semibold">Deadline Kebutuhan</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('deadline')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-semibold">Catatan Tambahan</label>
                <textarea name="additional_notes" rows="3"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('additional_notes') }}</textarea>
                @error('additional_notes')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                    Kirim Permintaan
                </button>
                <a href="{{ route('buyer.requests.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


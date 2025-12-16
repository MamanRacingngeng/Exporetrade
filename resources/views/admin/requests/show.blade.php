@extends('layouts.app')

@section('title', 'Detail Permintaan')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.requests.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke daftar</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Detail Permintaan</h1>

    <div class="bg-white p-8 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-bold mb-4">Informasi Permintaan</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Nama Produk</h3>
                <p class="text-gray-900">{{ $productRequest->product_name }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Buyer</h3>
                <p class="text-gray-900">{{ $productRequest->buyer->name }} ({{ $productRequest->buyer->email }})</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Status</h3>
                <span class="px-3 py-1 text-sm rounded-full
                    @if($productRequest->status === 'pending_analysis') bg-yellow-100 text-yellow-800
                    @elseif($productRequest->status === 'offered') bg-blue-100 text-blue-800
                    @elseif($productRequest->status === 'processing') bg-purple-100 text-purple-800
                    @elseif($productRequest->status === 'shipped') bg-indigo-100 text-indigo-800
                    @elseif($productRequest->status === 'completed') bg-green-100 text-green-800
                    @endif">
                    {{ $productRequest->status_label }}
                </span>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Spesifikasi</h3>
                <p class="text-gray-900">{{ $productRequest->specification ?: '-' }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Jumlah</h3>
                <p class="text-gray-900">{{ $productRequest->quantity ?: '-' }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Negara Tujuan</h3>
                <p class="text-gray-900">{{ $productRequest->destination_country ?: '-' }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Deadline</h3>
                <p class="text-gray-900">{{ $productRequest->deadline ? $productRequest->deadline->format('d M Y') : '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <h3 class="font-semibold text-gray-700 mb-2">Catatan Tambahan</h3>
                <p class="text-gray-900">{{ $productRequest->additional_notes ?: '-' }}</p>
            </div>
        </div>
    </div>

    @if($productRequest->status === 'pending_analysis')
        <div class="bg-white p-8 rounded-lg shadow mb-6">
            <h2 class="text-2xl font-bold mb-4">Buat Penawaran</h2>
            <form action="{{ route('admin.requests.offers.store', $productRequest) }}" method="POST">
                @csrf
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Total Harga</label>
                        <input type="number" name="total_price" step="0.01" value="{{ old('total_price') }}"
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Mata Uang <span class="text-red-500">*</span></label>
                        <input type="text" name="currency" value="{{ old('currency', 'USD') }}" required
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Detail Penawaran <span class="text-red-500">*</span></label>
                    <textarea name="offer_details" rows="4" required
                        class="w-full px-3 py-2 border rounded-lg">{{ old('offer_details') }}</textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Kirim Penawaran ke Buyer
                </button>
            </form>
        </div>
    @endif

    @if($productRequest->offers->isNotEmpty())
        <div class="bg-white p-8 rounded-lg shadow mb-6">
            <h2 class="text-2xl font-bold mb-4">Penawaran</h2>
            @foreach($productRequest->offers as $offer)
                <div class="border rounded-lg p-6 mb-4">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Dibuat oleh: {{ $offer->admin->name }}</p>
                            <p class="text-sm text-gray-600">Tanggal: {{ $offer->sent_at->format('d M Y H:i') }}</p>
                        </div>
                        <span class="px-3 py-1 text-sm rounded-full
                            @if($offer->status === 'pending_buyer') bg-yellow-100 text-yellow-800
                            @elseif($offer->status === 'accepted') bg-green-100 text-green-800
                            @elseif($offer->status === 'rejected') bg-red-100 text-red-800
                            @endif">
                            {{ $offer->status_label }}
                        </span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold">
                            @if($offer->total_price)
                                {{ number_format($offer->total_price, 2) }} {{ $offer->currency }}
                            @else
                                Harga akan disesuaikan
                            @endif
                        </p>
                        <p class="text-gray-700 mt-2">{{ $offer->offer_details }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($productRequest->fulfillment)
        <div class="bg-white p-8 rounded-lg shadow mb-6">
            <h2 class="text-2xl font-bold mb-4">Update Pemenuhan</h2>
            <form action="{{ route('admin.requests.fulfillment.update', $productRequest) }}" method="POST">
                @csrf
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="processing" {{ $productRequest->fulfillment->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped" {{ $productRequest->fulfillment->status === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="delivered" {{ $productRequest->fulfillment->status === 'delivered' ? 'selected' : '' }}>Terkirim</option>
                            <option value="completed" {{ $productRequest->fulfillment->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Shipping Provider</label>
                        <input type="text" name="shipping_provider" value="{{ $productRequest->fulfillment->shipping_provider }}"
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Tracking Number</label>
                        <input type="text" name="tracking_number" value="{{ $productRequest->fulfillment->tracking_number }}"
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Tanggal Pengiriman</label>
                        <input type="datetime-local" name="shipped_at" 
                            value="{{ $productRequest->fulfillment->shipped_at ? $productRequest->fulfillment->shipped_at->format('Y-m-d\TH:i') : '' }}"
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update Pemenuhan
                </button>
            </form>
        </div>
    @endif
</div>
@endsection


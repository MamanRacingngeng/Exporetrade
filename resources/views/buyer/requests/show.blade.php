@extends('layouts.app')

@section('title', 'Detail Permintaan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('buyer.requests.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke daftar</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Detail Permintaan</h1>

    <div class="bg-white p-8 rounded-lg shadow mb-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Nama Produk</h3>
                <p class="text-gray-900">{{ $productRequest->product_name }}</p>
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

    @if($productRequest->offers->isNotEmpty())
        <div class="bg-white p-8 rounded-lg shadow mb-6">
            <h2 class="text-2xl font-bold mb-4">Penawaran</h2>
            @foreach($productRequest->offers as $offer)
                <div class="border rounded-lg p-6 mb-4">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Dikirim oleh: {{ $offer->admin->name }}</p>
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
                    <div class="mb-4">
                        <p class="text-lg font-semibold">
                            @if($offer->total_price)
                                {{ number_format($offer->total_price, 2) }} {{ $offer->currency }}
                            @else
                                Harga akan disesuaikan
                            @endif
                        </p>
                        <p class="text-gray-700 mt-2">{{ $offer->offer_details }}</p>
                    </div>
                    @if($offer->status === 'pending_buyer')
                        <div class="flex gap-4">
                            <form action="{{ route('buyer.offers.accept', $offer) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Terima Penawaran
                                </button>
                            </form>
                            <form action="{{ route('buyer.offers.reject', $offer) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                                    Tolak Penawaran
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($productRequest->fulfillment)
        <div class="bg-white p-8 rounded-lg shadow mb-6">
            <h2 class="text-2xl font-bold mb-4">Status Pemenuhan</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Status</h3>
                    <span class="px-3 py-1 text-sm rounded-full
                        @if($productRequest->fulfillment->status === 'processing') bg-purple-100 text-purple-800
                        @elseif($productRequest->fulfillment->status === 'shipped') bg-indigo-100 text-indigo-800
                        @elseif($productRequest->fulfillment->status === 'delivered') bg-blue-100 text-blue-800
                        @elseif($productRequest->fulfillment->status === 'completed') bg-green-100 text-green-800
                        @endif">
                        {{ $productRequest->fulfillment->status_label }}
                    </span>
                </div>
                @if($productRequest->fulfillment->shipping_provider)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Shipping Provider</h3>
                        <p class="text-gray-900">{{ $productRequest->fulfillment->shipping_provider }}</p>
                    </div>
                @endif
                @if($productRequest->fulfillment->tracking_number)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Tracking Number</h3>
                        <p class="text-gray-900">{{ $productRequest->fulfillment->tracking_number }}</p>
                    </div>
                @endif
                @if($productRequest->fulfillment->shipped_at)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Tanggal Pengiriman</h3>
                        <p class="text-gray-900">{{ $productRequest->fulfillment->shipped_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>

            @if($productRequest->fulfillment->status === 'shipped' || $productRequest->fulfillment->status === 'delivered')
                @if(!$productRequest->fulfillment->buyer_confirmed_at)
                    <div class="mt-6">
                        <form action="{{ route('buyer.requests.confirm_receipt', $productRequest) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                                Konfirmasi Penerimaan
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mt-6">
                        <p class="text-green-600 font-semibold">✓ Penerimaan telah dikonfirmasi pada {{ $productRequest->fulfillment->buyer_confirmed_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
@endsection


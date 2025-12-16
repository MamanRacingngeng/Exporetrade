@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Exporetrade – Your Global Product Sourcing Partner
        </h1>
        <p class="text-xl text-gray-700 mb-8">
            Kami membantu buyer domestik dan internasional memenuhi kebutuhan produk apa pun
            melalui jaringan supplier terpercaya. Fokus kami adalah solusi, bukan sekadar jualan produk.
        </p>

        <div class="flex justify-center gap-4">
            @auth
                @if(auth()->user()->isBuyer())
                    <a href="{{ route('buyer.requests.create') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Ajukan Kebutuhan Produk
                    </a>
                @endif
            @else
                <a href="{{ route('register', ['role' => 'buyer']) }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                    Daftar sebagai Buyer
                </a>
                <a href="{{ route('register', ['role' => 'supplier']) }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                    Daftar sebagai Supplier
                </a>
            @endauth
        </div>
    </div>

    <div class="mt-16 grid md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-2">Permintaan Produk</h3>
            <p class="text-gray-600">Sampaikan kebutuhan produk Anda, dan kami akan menghadirkan solusinya.</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-2">Jaringan Supplier</h3>
            <p class="text-gray-600">Akses ke jaringan supplier terpercaya untuk berbagai jenis produk.</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-2">Fulfillment Service</h3>
            <p class="text-gray-600">Layanan pemenuhan kebutuhan dari analisis hingga pengiriman.</p>
        </div>
    </div>
</div>
@endsection


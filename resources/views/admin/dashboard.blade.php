@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Total Permintaan</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_requests'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Menunggu Analisis</h3>
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_analysis'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Diproses</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $stats['processing'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Selesai</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['completed'] }}</p>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Total Buyers</h3>
        <p class="text-3xl font-bold">{{ $stats['total_buyers'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-600 mb-2">Total Suppliers</h3>
        <p class="text-3xl font-bold">{{ $stats['total_suppliers'] }}</p>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Permintaan Terbaru</h2>
    @if($recentRequests->isEmpty())
        <p class="text-gray-600">Belum ada permintaan.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buyer</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentRequests as $request)
                        <tr>
                            <td class="px-4 py-3">{{ $request->product_name }}</td>
                            <td class="px-4 py-3">{{ $request->buyer->name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if($request->status === 'pending_analysis') bg-yellow-100 text-yellow-800
                                    @elseif($request->status === 'offered') bg-blue-100 text-blue-800
                                    @elseif($request->status === 'processing') bg-purple-100 text-purple-800
                                    @elseif($request->status === 'shipped') bg-indigo-100 text-indigo-800
                                    @elseif($request->status === 'completed') bg-green-100 text-green-800
                                    @endif">
                                    {{ $request->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $request->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.requests.show', $request) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection


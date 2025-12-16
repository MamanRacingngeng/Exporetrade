@extends('layouts.app')

@section('title', 'Permintaan Saya')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold">Permintaan Saya</h1>
    <a href="{{ route('buyer.requests.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Ajukan Permintaan Baru
    </a>
</div>

@if($requests->isEmpty())
    <div class="bg-white p-8 rounded-lg shadow text-center">
        <p class="text-gray-600 mb-4">Anda belum memiliki permintaan produk.</p>
        <a href="{{ route('buyer.requests.create') }}" class="text-blue-600 hover:underline">Ajukan permintaan pertama Anda</a>
    </div>
@else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($requests as $request)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $request->product_name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $request->quantity ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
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
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $request->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('buyer.requests.show', $request) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $requests->links() }}
    </div>
@endif
@endsection


@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold">Manajemen Supplier</h1>
    <div class="flex gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800">← Dashboard</a>
        <a href="{{ route('admin.suppliers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Supplier
        </a>
    </div>
</div>

@if($suppliers->isEmpty())
    <div class="bg-white p-8 rounded-lg shadow text-center">
        <p class="text-gray-600 mb-4">Belum ada supplier terdaftar.</p>
        <a href="{{ route('admin.suppliers.create') }}" class="text-blue-600 hover:underline">Tambah supplier pertama</a>
    </div>
@else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Negara</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($suppliers as $supplier)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $supplier->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $supplier->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $supplier->supplierProfile->company_name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $supplier->supplierProfile->country ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.suppliers.show', $supplier) }}" class="text-blue-600 hover:text-blue-800 mr-3">Detail</a>
                            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-green-600 hover:text-green-800 mr-3">Edit</a>
                            <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $suppliers->links() }}
    </div>
@endif
@endsection


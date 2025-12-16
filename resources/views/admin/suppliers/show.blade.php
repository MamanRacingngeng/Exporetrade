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
            @endif
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection


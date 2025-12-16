<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SupplierProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = User::where('role', 'supplier')
            ->with('supplierProfile')
            ->latest()
            ->paginate(20);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'supplier',
        ]);

        SupplierProfile::create([
            'user_id' => $user->id,
            'company_name' => $validated['company_name'],
            'country' => $validated['country'],
            'contact_person' => $validated['contact_person'],
            'phone' => $validated['phone'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(User $supplier)
    {
        if ($supplier->role !== 'supplier') {
            abort(404);
        }

        $supplier->load('supplierProfile');

        return view('admin.suppliers.show', compact('supplier'));
    }

    public function edit(User $supplier)
    {
        if ($supplier->role !== 'supplier') {
            abort(404);
        }

        $supplier->load('supplierProfile');

        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, User $supplier)
    {
        if ($supplier->role !== 'supplier') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $supplier->id,
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'company_name' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $supplier->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (!empty($validated['password'])) {
            $supplier->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        $supplier->supplierProfile()->updateOrCreate(
            ['user_id' => $supplier->id],
            [
                'company_name' => $validated['company_name'],
                'country' => $validated['country'],
                'contact_person' => $validated['contact_person'],
                'phone' => $validated['phone'],
                'notes' => $validated['notes'],
            ]
        );

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(User $supplier)
    {
        if ($supplier->role !== 'supplier') {
            abort(404);
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}

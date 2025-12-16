<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SupplierProfile;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        // Get featured suppliers first (sorted by priority, then by date)
        $featuredSuppliers = User::where('role', 'supplier')
            ->whereHas('supplierProfile', function($query) {
                $query->featured();
            })
            ->with('supplierProfile')
            ->get()
            ->sortByDesc(function($supplier) {
                return $supplier->supplierProfile->priority ?? 0;
            })
            ->values();

        // Get other suppliers (non-featured or expired)
        $otherSuppliers = User::where('role', 'supplier')
            ->whereDoesntHave('supplierProfile', function($query) {
                $query->featured();
            })
            ->with('supplierProfile')
            ->latest()
            ->paginate(12);

        return view('buyer.suppliers.index', compact('featuredSuppliers', 'otherSuppliers'));
    }

    public function show(User $supplier)
    {
        if ($supplier->role !== 'supplier') {
            abort(404);
        }

        $supplier->load('supplierProfile');

        return view('buyer.suppliers.show', compact('supplier'));
    }
}

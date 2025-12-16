<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductRequest;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_requests' => ProductRequest::count(),
            'pending_analysis' => ProductRequest::where('status', ProductRequest::STATUS_PENDING_ANALYSIS)->count(),
            'offered' => ProductRequest::where('status', ProductRequest::STATUS_OFFERED)->count(),
            'processing' => ProductRequest::where('status', ProductRequest::STATUS_PROCESSING)->count(),
            'shipped' => ProductRequest::where('status', ProductRequest::STATUS_SHIPPED)->count(),
            'completed' => ProductRequest::where('status', ProductRequest::STATUS_COMPLETED)->count(),
            'total_buyers' => User::where('role', 'buyer')->count(),
            'total_suppliers' => User::where('role', 'supplier')->count(),
        ];

        $recentRequests = ProductRequest::with('buyer')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests'));
    }
}

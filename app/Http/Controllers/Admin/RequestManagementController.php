<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateFulfillmentRequest;
use App\Models\ProductRequest;
use App\Models\Offer;
use App\Models\Fulfillment;
use App\Models\RequestStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequestManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductRequest::with('buyer');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhereHas('buyer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $requests = $query->latest()->paginate(20);

        return view('admin.requests.index', compact('requests'));
    }

    public function show(ProductRequest $productRequest)
    {
        $productRequest->load([
            'buyer',
            'offers.admin',
            'fulfillment.supplier',
            'statusHistories.changedBy'
        ]);

        return view('admin.requests.show', compact('productRequest'));
    }

    public function updateStatus(Request $request, ProductRequest $productRequest)
    {
        $request->validate([
            'status' => 'required|string|in:pending_analysis,offered,processing,shipped,completed',
            'note' => 'nullable|string',
        ]);

        $oldStatus = $productRequest->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($productRequest, $oldStatus, $newStatus, $request) {
            $productRequest->update(['status' => $newStatus]);

            RequestStatusHistory::create([
                'product_request_id' => $productRequest->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'changed_by' => Auth::id(),
                'note' => $request->note,
            ]);
        });

        return back()->with('success', 'Status permintaan telah diperbarui.');
    }

    public function storeOffer(StoreOfferRequest $request, ProductRequest $productRequest)
    {
        if ($productRequest->status !== ProductRequest::STATUS_PENDING_ANALYSIS) {
            return back()->with('error', 'Hanya permintaan dengan status "Menunggu Analisis" yang dapat diberikan penawaran.');
        }

        DB::transaction(function () use ($request, $productRequest) {
            $offer = Offer::create([
                'product_request_id' => $productRequest->id,
                'admin_id' => Auth::id(),
                'total_price' => $request->total_price,
                'currency' => $request->currency,
                'offer_details' => $request->offer_details,
                'status' => Offer::STATUS_PENDING_BUYER,
                'sent_at' => now(),
            ]);

            $productRequest->update([
                'status' => ProductRequest::STATUS_OFFERED,
            ]);

            RequestStatusHistory::create([
                'product_request_id' => $productRequest->id,
                'from_status' => ProductRequest::STATUS_PENDING_ANALYSIS,
                'to_status' => ProductRequest::STATUS_OFFERED,
                'changed_by' => Auth::id(),
                'note' => 'Penawaran dibuat dan dikirim ke buyer.',
            ]);
        });

        return back()->with('success', 'Penawaran telah dibuat dan dikirim ke buyer.');
    }

    public function updateFulfillment(UpdateFulfillmentRequest $request, ProductRequest $productRequest)
    {
        if (!$productRequest->fulfillment) {
            return back()->with('error', 'Belum ada data pemenuhan untuk permintaan ini.');
        }

        $fulfillment = $productRequest->fulfillment;
        $oldStatus = $fulfillment->status;

        DB::transaction(function () use ($request, $fulfillment, $productRequest, $oldStatus) {
            $fulfillment->update([
                'status' => $request->status,
                'shipping_provider' => $request->shipping_provider,
                'tracking_number' => $request->tracking_number,
                'shipped_at' => $request->shipped_at ? now()->parse($request->shipped_at) : $fulfillment->shipped_at,
                'delivered_at' => $request->delivered_at ? now()->parse($request->delivered_at) : $fulfillment->delivered_at,
            ]);

            // Update product request status based on fulfillment status
            if ($request->status === Fulfillment::STATUS_SHIPPED) {
                $productRequest->update(['status' => ProductRequest::STATUS_SHIPPED]);
            }

            RequestStatusHistory::create([
                'product_request_id' => $productRequest->id,
                'from_status' => $oldStatus,
                'to_status' => $request->status,
                'changed_by' => Auth::id(),
                'note' => 'Status pemenuhan diperbarui oleh admin.',
            ]);
        });

        return back()->with('success', 'Data pemenuhan telah diperbarui.');
    }
}

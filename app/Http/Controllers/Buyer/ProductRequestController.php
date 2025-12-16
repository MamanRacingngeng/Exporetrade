<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequestRequest;
use App\Models\ProductRequest;
use App\Models\Offer;
use App\Models\Fulfillment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductRequestController extends Controller
{
    public function index()
    {
        $requests = ProductRequest::where('buyer_id', Auth::id())
            ->with(['offers', 'fulfillment'])
            ->latest()
            ->paginate(10);

        return view('buyer.requests.index', compact('requests'));
    }

    public function create()
    {
        return view('buyer.requests.create');
    }

    public function store(StoreProductRequestRequest $request)
    {
        $productRequest = ProductRequest::create([
            'buyer_id' => Auth::id(),
            'product_name' => $request->product_name,
            'specification' => $request->specification,
            'quantity' => $request->quantity,
            'destination_country' => $request->destination_country,
            'deadline' => $request->deadline,
            'additional_notes' => $request->additional_notes,
            'status' => ProductRequest::STATUS_PENDING_ANALYSIS,
        ]);

        return redirect()->route('buyer.requests.index')
            ->with('success', 'Permintaan Anda telah dikirim. Admin akan menganalisis kebutuhan Anda.');
    }

    public function show(ProductRequest $productRequest)
    {
        // Ensure buyer can only see their own requests
        if ($productRequest->buyer_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $productRequest->load(['offers.admin', 'fulfillment.supplier', 'statusHistories.changedBy']);

        return view('buyer.requests.show', compact('productRequest'));
    }

    public function acceptOffer(Offer $offer)
    {
        // Ensure offer belongs to buyer's request
        if ($offer->productRequest->buyer_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($offer->status !== Offer::STATUS_PENDING_BUYER) {
            return back()->with('error', 'Penawaran ini sudah tidak dapat diterima.');
        }

        DB::transaction(function () use ($offer) {
            $offer->update([
                'status' => Offer::STATUS_ACCEPTED,
                'responded_at' => now(),
            ]);

            $offer->productRequest->update([
                'status' => ProductRequest::STATUS_PROCESSING,
            ]);

            // Create fulfillment record
            Fulfillment::create([
                'product_request_id' => $offer->product_request_id,
                'offer_id' => $offer->id,
                'status' => Fulfillment::STATUS_PROCESSING,
            ]);
        });

        return back()->with('success', 'Penawaran telah diterima. Admin akan memproses pemenuhan kebutuhan Anda.');
    }

    public function rejectOffer(Offer $offer)
    {
        // Ensure offer belongs to buyer's request
        if ($offer->productRequest->buyer_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($offer->status !== Offer::STATUS_PENDING_BUYER) {
            return back()->with('error', 'Penawaran ini sudah tidak dapat ditolak.');
        }

        $offer->update([
            'status' => Offer::STATUS_REJECTED,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Penawaran telah ditolak.');
    }

    public function confirmReceipt(ProductRequest $productRequest)
    {
        // Ensure request belongs to buyer
        if ($productRequest->buyer_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if (!$productRequest->fulfillment) {
            return back()->with('error', 'Belum ada data pemenuhan untuk permintaan ini.');
        }

        $fulfillment = $productRequest->fulfillment;

        if ($fulfillment->status !== Fulfillment::STATUS_SHIPPED && $fulfillment->status !== Fulfillment::STATUS_DELIVERED) {
            return back()->with('error', 'Status pemenuhan belum memungkinkan untuk konfirmasi penerimaan.');
        }

        DB::transaction(function () use ($fulfillment, $productRequest) {
            $fulfillment->update([
                'status' => Fulfillment::STATUS_COMPLETED,
                'buyer_confirmed_at' => now(),
            ]);

            $productRequest->update([
                'status' => ProductRequest::STATUS_COMPLETED,
            ]);
        });

        return back()->with('success', 'Terima kasih! Konfirmasi penerimaan telah dicatat. Transaksi selesai.');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fulfillment extends Model
{
    protected $fillable = [
        'product_request_id',
        'offer_id',
        'supplier_id',
        'status',
        'shipping_provider',
        'tracking_number',
        'shipped_at',
        'delivered_at',
        'buyer_confirmed_at',
    ];

    // Status constants
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_COMPLETED = 'completed';

    protected $casts = [
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'buyer_confirmed_at' => 'datetime',
    ];

    // Relationships
    public function productRequest()
    {
        return $this->belongsTo(ProductRequest::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    // Helper methods
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PROCESSING => 'Diproses',
            self::STATUS_SHIPPED => 'Dikirim',
            self::STATUS_DELIVERED => 'Terkirim',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Unknown',
        };
    }
}

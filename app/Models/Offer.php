<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'product_request_id',
        'admin_id',
        'total_price',
        'currency',
        'offer_details',
        'status',
        'sent_at',
        'responded_at',
    ];

    // Status constants
    const STATUS_PENDING_BUYER = 'pending_buyer';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_EXPIRED = 'expired';

    protected $casts = [
        'total_price' => 'decimal:2',
        'sent_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    // Relationships
    public function productRequest()
    {
        return $this->belongsTo(ProductRequest::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Helper methods
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING_BUYER => 'Menunggu Respon Buyer',
            self::STATUS_ACCEPTED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => 'Unknown',
        };
    }
}

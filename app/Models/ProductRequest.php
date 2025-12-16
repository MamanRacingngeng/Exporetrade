<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRequest extends Model
{
    protected $fillable = [
        'buyer_id',
        'product_name',
        'specification',
        'quantity',
        'destination_country',
        'deadline',
        'additional_notes',
        'status',
    ];

    // Status constants
    const STATUS_PENDING_ANALYSIS = 'pending_analysis';
    const STATUS_OFFERED = 'offered';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_COMPLETED = 'completed';

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function fulfillment()
    {
        return $this->hasOne(Fulfillment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(RequestStatusHistory::class);
    }

    // Helper methods
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING_ANALYSIS => 'Menunggu Analisis',
            self::STATUS_OFFERED => 'Ditawarkan',
            self::STATUS_PROCESSING => 'Diproses',
            self::STATUS_SHIPPED => 'Dikirim',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Unknown',
        };
    }
}

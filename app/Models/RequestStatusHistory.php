<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestStatusHistory extends Model
{
    protected $fillable = [
        'product_request_id',
        'from_status',
        'to_status',
        'changed_by',
        'note',
    ];

    // Relationships
    public function productRequest()
    {
        return $this->belongsTo(ProductRequest::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

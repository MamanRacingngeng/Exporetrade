<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierProfile extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'country',
        'contact_person',
        'phone',
        'notes',
        'is_featured',
        'featured_until',
        'priority',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
            ->where(function($q) {
                $q->whereNull('featured_until')
                  ->orWhere('featured_until', '>=', now());
            });
    }

    // Helper methods
    public function isCurrentlyFeatured(): bool
    {
        if (!$this->is_featured) {
            return false;
        }

        if ($this->featured_until === null) {
            return true;
        }

        return $this->featured_until >= now();
    }
}

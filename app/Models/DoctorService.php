<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorService extends Model
{
    protected $table = 'doctor_services';

    protected $fillable = [
        'client_id',
        'title',
        'description',
        'icon',
        'price',
        'duration',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the client associated with this service
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Scope to get active services
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get formatted price
     */
    public function getFormattedPrice(): string
    {
        if (!$this->price) {
            return 'Contact for pricing';
        }
        return '₹' . number_format($this->price / 100, 2);
    }
}

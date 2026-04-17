<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'client_id',
        'patient_name',
        'patient_phone',
        'appointment_date',
        'appointment_time',
        'status',
        'notes',
        'email',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    /**
     * Get the client associated with this appointment
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Scope to get upcoming appointments
     */
    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now())
                     ->where('status', '!=', 'cancelled')
                     ->orderBy('appointment_date');
    }

    /**
     * Scope to get pending appointments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if appointment is in the past
     */
    public function isPast(): bool
    {
        return $this->appointment_date < now();
    }
}

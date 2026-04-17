<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorProfile extends Model
{
    protected $fillable = [
        'client_id',
        'doctor_name',
        'specialization',
        'experience',
        'qualification',
        'bio',
        'clinic_name',
        'profile_image',
        'about',
    ];

    /**
     * Get the client associated with this doctor profile
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the services offered by this doctor
     */
    public function services(): HasMany
    {
        return $this->through('client')->has('services');
    }

    /**
     * Get the appointments for this doctor
     */
    public function appointments(): HasMany
    {
        return $this->through('client')->has('appointments');
    }

    /**
     * Get clinic timings
     */
    public function clinicTimings(): HasMany
    {
        return $this->through('client')->has('clinicTimings');
    }
}

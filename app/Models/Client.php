<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\ClientSetting;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    // Minimal fillable for admin-created clients. Extended settings are managed by client admin.
    protected $fillable = [
        'name',
        'business_name',
        'email',
        'niche',
        'api_key',
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the parent admin client
     */
    public function parent()
    {
        return $this->belongsTo(Client::class, 'parent_id');
    }

    /**
     * Get the sub-clients managed by this admin
     */
    public function subClients()
    {
        return $this->hasMany(Client::class, 'parent_id');
    }

    /**
     * Get the FAQs for the client.
     */
    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    /**
     * Get the Testimonials for the client.
     */
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /**
     * Get the Team Members for the client.
     */
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class)->orderBy('order');
    }

    /**
     * Get the leads for the client.
     */
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Get the payments for the client.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get total amount paid by client in rupees
     */
    public function getTotalPaidAttribute(): string
    {
        $total = $this->payments()->sum('amount');
        return '₹' . number_format($total / 100, 2);
    }

    /**
     * Get total amount paid by client as integer (in paise)
     */
    public function totalPaidAmount(): int
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Check if client is an admin
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Get all clients (own clients if admin, or self if regular client)
     */
    public function getManagedClients()
    {
        if ($this->isAdmin()) {
            return $this->subClients()->with(['payments'])->get();
        }
        return collect([$this]);
    }

    /**
     * Get total revenue for all managed clients
     */
    public function getManagedClientsRevenue(): int
    {
        if ($this->isAdmin()) {
            return Payment::whereIn('client_id', $this->subClients()->pluck('id'))->sum('amount');
        }
        return $this->totalPaidAmount();
    }

    /**
     * Get the doctor profile for this client (for doctor clinic templates)
     */
    public function doctorProfile()
    {
        return $this->hasOne(DoctorProfile::class);
    }

    /**
     * Get the client settings record (migrated extended fields)
     */
    public function clientSetting()
    {
        return $this->hasOne(ClientSetting::class);
    }

    /**
     * Get doctor template settings for this client.
     */
    public function doctorTemplateSetting()
    {
        return $this->hasOne(DoctorTemplateSetting::class);
    }

    /**
     * Get appointments for this client
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get services offered by this client (doctor)
     */
    public function services()
    {
        return $this->hasMany(DoctorService::class);
    }

    /**
     * Get clinic timings for this client
     */
    public function clinicTimings()
    {
        return $this->hasMany(ClinicTiming::class);
    }

    /**
     * Get gallery images for the client.
     */
    public function galleryImages()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('order');
    }
}
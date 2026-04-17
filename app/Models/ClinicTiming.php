<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicTiming extends Model
{
    protected $table = 'clinic_timings';

    protected $fillable = [
        'client_id',
        'day',
        'open_time',
        'close_time',
        'is_open',
        'break_time',
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'break_time' => 'json',
    ];

    /**
     * Get the client associated with this timing
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get opening hours as formatted string
     */
    public function getHoursString(): string
    {
        if (!$this->is_open) {
            return 'Closed';
        }
        
        $open = $this->open_time instanceof \Carbon\Carbon 
            ? $this->open_time->format('h:i A')
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->open_time)->format('h:i A');
            
        $close = $this->close_time instanceof \Carbon\Carbon
            ? $this->close_time->format('h:i A')
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->close_time)->format('h:i A');

        return "$open - $close";
    }

    /**
     * Check if clinic is currently open
     */
    public function isCurrentlyOpen(): bool
    {
        if (!$this->is_open) {
            return false;
        }

        $today = strtolower(now()->format('l'));
        $currentTime = now()->format('H:i');

        // Check if today matches
        if (strtolower($this->day) !== $today) {
            return false;
        }

        $openTime = ($this->open_time instanceof \Carbon\Carbon 
            ? $this->open_time 
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->open_time)
        )->format('H:i');
        
        $closeTime = ($this->close_time instanceof \Carbon\Carbon 
            ? $this->close_time 
            : \Carbon\Carbon::createFromFormat('H:i:s', $this->close_time)
        )->format('H:i');

        return $currentTime >= $openTime && $currentTime <= $closeTime;
    }
}

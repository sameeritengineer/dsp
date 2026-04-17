<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'phone',
        'message',
        'source',
    ];

    /**
     * Get the client that owns the lead.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}